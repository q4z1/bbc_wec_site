<?php

namespace App\Http\Controllers;

use App\Models\GameDate;
use App\Models\Player;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth', ['only' => ['delete', 'update']]);
  }
  public function index(Request $request)
  {
    return view('registration', [
      'gamedates' => GameDate::getUpcomingGames(), 'calstart' => date("Y-m-01", strtotime('-1 month'))
    ]);
  }

  public function update(Request $request, Registration $reg)
  {
    //
  }

  public function delete(Registration $reg)
  {
    $reg = Registration::where('id', $reg->id)->first();
    $gd = GameDate::where('id', $reg->game_date_id)->first();
    $p = Player::where('id', $reg->player_id)->first();
    $u = User::where('name', $p->nickname)->first();
    if (!(in_array(auth()->user()->role, ['a','s'])) && !($u && $u->id == auth()->id() && time() < (strtotime($gd->date) - 60 * 60))) return ['success' => false, 'msg' => 'Not valid.'];
    $reg->delete();
    return ['success' => true, 'dates' => GameDate::getUpcomingGames()];
  }

  public function register(Request $request, GameDate $date)
  {
    $fp = trim((string) $request->input('fp', ''));
    // FormData stringifies null/undefined, so those arrive as literal strings -> no fingerprint
    if (in_array(strtolower($fp), ['null', 'undefined'], true)) $fp = '';
    if($fp == "8498c820060b7eccee8f52b9d652bf27"
        || $fp == "c37e01dbcff0a6788416675c72a0c1c1"
    /* || 
      $fp == "eb5c7e758aa46050dca275cf4a52e9f6" ||
      $fp == "1c11210e85a5300389ecf33a4fee0342" ||
      $fp == "0e30d84adb7be068e96a1a1deb5aeb8f"
      */
      ){
      return ['success' => false, 'msg' => 'Access forbidden!'];
    }
    $nickname = trim((string) $request->input('nickname', ""));
    // FormData stringifies null/undefined, so "null"/"undefined" arrive as literal nicknames
    if ($nickname === "" || in_array(strtolower($nickname), ['null', 'undefined'], true)) {
      return ['success' => false, 'msg' => 'Username empty!'];
    }
    if (strpbrk($nickname, '<>') !== false) return ['success' => false, 'msg' => 'The characters < and > are not allowed in nicknames!'];
    if (time() > (strtotime($date->date) - 20 * 60)) return ['success' => false, 'msg' => 'Registration too late (less than 20 minutes before the game)!'];
    $p = Player::where('nickname', $nickname)->first();
    if (!$p && $date->step < 2) {
      $p = new Player();
      $p->nickname = $nickname;
      $p->new = 1;
      $p->save();
    } elseif(!$p && $date->step > 1){
        return ['success' => false, 'msg' => 'Not applicable for new players!'];
    }
    else {
      if($date->step > 1){
        // check if player registered other $date->step games substracting tickets then
        $open = 0;
        $ndates = GameDate::getNextGamesByStep($date->step); 
        if(!is_null($ndates)){
          foreach($ndates as $ndate){
            if(!is_null($ndate->regs)){
              foreach($ndate->regs as $reg){
                if($reg->player_id == $p->id) $open++;
              }
            }
          }
        }
        if(($p["s" . $date->step . "_tickets"] - $open) < 1){
          return ['success' => false, 'msg' => 'Not enough tickets!'];
        }
      }
    }
    if (auth() && auth()->user() && in_array(auth()->user()->role, ['a','s'])) {
      if (Registration::where([['game_date_id', $date->id], ['player_id', $p->id]])->first()) {
        return ['success' => false, 'msg' => 'Already registered!'];
      }
    } else {
      if (Registration::where('game_date_id', $date->id)
          ->where(function($query) use ($p, $request, $fp) {
              $query->where('player_id', $p->id)
                  ->orWhere('ip', $request->ip());
              // only a real fingerprint identifies a device; a blank one would match every other blank
              if ($fp !== '') $query->orWhere('fp', $fp);
          })->first()) return ['success' => false, 'msg' => 'Already registered!'];
    }
    $reg = new Registration();
    $reg->game_date_id = $date->id;
    $reg->player_id = $p->id;
    $reg->fp = $fp;
    $reg->ip = $request->ip();
    $reg->save();
    return ['success' => true, 'dates' => GameDate::getUpcomingGames()];
  }
}
