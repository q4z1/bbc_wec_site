<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\Player;
use App\Models\PlayerAward;
use App\Models\Action;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AwardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:a,s']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $awards = Cache::rememberForever('awards', function () {
            return Award::get();
        });
        $players = Cache::rememberForever('players', function () {
            return Player::orderBy('nickname', 'ASC')->get();
        });
        return view('awards', [
            'awards' => $awards, 
            'players' => $players
        ]);
    }

    public function upload(Request $request){
        if(!$request->hasFile('award')) return ['success' => false, 'msg' => 'Uploaded File invalid.'];
        $request->validate(['award' => 'file|mimes:png,jpg,jpeg,gif,webp,svg|max:5120']);
        $path = str_replace('public', '/storage', $request->file('award')->store('public/awards'));
        $award = new Award();
        $award->filename = $path;
        $award->title = $request->title;
        $award->save();
        Cache::forget('awards');
        $awards = Cache::rememberForever('awards', function () {
            return Award::get();
        });
        $action = new Action();
        $action->action = "Award " . $award->title . " uploaded.";
        $action->reason = $request->input('reason', "n/a");
        $action->user = Auth::id();
        $action->save();
        return ['success' => true, 'msg' => 'Award uploaded.', 'awards' => $awards];
    }

    public function edit(Request $request, Award $award){
        if($request->hasFile('award')){
            $request->validate(['award' => 'file|mimes:png,jpg,jpeg,gif,webp,svg|max:5120']);
            Storage::delete('public/awards/' . basename($award->filename));
            $path = '/storage/awards/' . basename($request->file('award')->store('public/awards'));
            $award->filename = $path;
        }
        $award->title = $request->title;
        $award->save();
        Cache::forget('awards');
        $awards = Cache::rememberForever('awards', function () {
            return Award::get();
        });
        $action = new Action();
        $action->action = "Award " . $award->title . " edited.";
        $action->reason = $request->input('reason', "n/a");
        $action->user = Auth::id();
        $action->save();
        return ['success' => true, 'msg' => 'Award updated.', 'awards' => $awards];
    }

    public function assign(Request $request, Award $award){
        $pas = PlayerAward::where("award_id", "=", $award->id)->get()->toArray();
        PlayerAward::where('award_id', $award->id)->delete();
        foreach($request->player as $player_id){
            $exists = false;
            foreach($pas as $i => $p){
              if($p['player_id'] == $player_id){
                 $exists = true;
                 unset($pas[$i]);
              }
            }
            $pa = new PlayerAward();
            $pa->award_id = $award->id;
            $pa->player_id = $player_id;
            $pa->save();
            $pl = Player::where("id", "=", $player_id)->get()->first();
            if(!$exists){
              $action = new Action();
              $action->action = "Award " . $award->title . " assigned to " . $pl->nickname . ".";
              $action->reason = $request->input('reason', "n/a");
              $action->user = Auth::id();
              $action->save();
            }
        }
        if(count($pas) > 0){
          foreach($pas as $a){
            $pl = Player::where("id", "=", $a['player_id'])->get()->first();
            $action = new Action();
            $action->action = "Award " . $award->title . " assigment removed from " . $pl->nickname . ".";
            $action->reason = $request->input('reason', "n/a");
            $action->user = Auth::id();
            $action->save();
          }
        }
        return ['success' => true];
    }


    public function assignments(Request $request, Award $award){
        return [
            'success' => true, 
            'assignments' => PlayerAward::where('award_id', $award->id)->with('player')->get()
            ->map(function ($a) {
                return $a->player;
            })
            ->filter()
            ->values()
        ];
    }

    public function delete(Request $request, Award $award){
        Storage::delete('public/awards/' . basename($award->filename));
        PlayerAward::where('award_id', $award->id)->delete();
        $award->delete();
        Cache::forget('awards');
        $awards = Cache::rememberForever('awards', function () {
            return Award::get();
        });
        $action = new Action();
        $action->action = "Award" . $award->title . " deleted.";
        $action->reason = $request->input('reason', "n/a");
        $action->user = Auth::id();
        $action->save();
        return ['success' => true, 'msg' => 'Award deleted.', 'awards' => $awards];
    }

}
