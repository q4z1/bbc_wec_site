<?php

namespace App\Http\Controllers;

use App\Models\ShoutBoxMessage;
use App\Models\Action;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShoutBoxMessageController extends Controller
{
    protected $ascii_emoji;

    public function __construct(){
        $this->middleware(['auth', 'role:a,s'], ['only' => ['delete']]);
        $this->ascii_emoji = [
            ' o/' => ' 👋',
            ' </3' => ' 💔',
            ' <3' => ' 💗',
            ' 8-D' => ' 😁',
            ' 8D' => ' 😁',
            ' :-D' => ' 😁',
            ' =-3' => ' 😁',
            ' =-D' => ' 😁',
            ' =3' => ' 😁',
            ' =D' => ' 😁',
            ' B^D' => ' 😁',
            ' X-D' => ' 😁',
            ' XD' => ' 😁',
            ' x-D' => ' 😁',
            ' xD' => ' 😁',
            ' :\')' => ' 😂',
            ' :\'-)' => ' 😂',
            ' :-))' => ' 😃',
            ' 8)' => ' 😄',
            ' :)' => ' 😄',
            ' :-)' => ' 😄',
            ' :3' => ' 😄',
            ' :D' => ' 😄',
            ' :]' => ' 😄',
            ' :^)' => ' 😄',
            ' :c)' => ' 😄',
            ' :o)' => ' 😄',
            ' :}' => ' 😄',
            ' :っ)' => ' 😄',
            ' =)' => ' 😄',
            ' =]' => ' 😄',
            ' 0:)' => ' 😇',
            ' 0:-)' => ' 😇',
            ' 0:-3' => ' 😇',
            ' 0:3' => ' 😇',
            ' 0;^)' => ' 😇',
            ' O:-)' => ' 😇',
            ' 3:)' => ' 😈',
            ' 3:-)' => ' 😈',
            ' }:)' => ' 😈',
            ' }:-)' => ' 😈',
            ' *)' => ' 😉',
            ' *-)' => ' 😉',
            ' :-,' => ' 😉',
            ' ;)' => ' 😉',
            ' ;-)' => ' 😉',
            ' ;-]' => ' 😉',
            ' ;D' => ' 😉',
            ' ;]' => ' 😉',
            ' ;^)' => ' 😉',
            ' :-|' => ' 😐',
            ' :|' => ' 😐',
            ' :(' => ' 😒',
            ' :-(' => ' 😒',
            ' :-<' => ' 😒',
            ' :-[' => ' 😒',
            ' :-c' => ' 😒',
            ' :<' => ' 😒',
            ' :[' => ' 😒',
            ' :c' => ' 😒',
            ' :{' => ' 😒',
            ' :っC' => ' 😒',
            ' %)' => ' 😖',
            ' %-)' => ' 😖',
            ' :-P' => ' 😜',
            ' :-b' => ' 😜',
            ' :-p' => ' 😜',
            ' :-Þ' => ' 😜',
            ' :-þ' => ' 😜',
            ' :P' => ' 😜',
            ' :b' => ' 😜',
            ' :p' => ' 😜',
            ' :Þ' => ' 😜',
            ' :þ' => ' 😜',
            ' ;(' => ' 😜',
            ' =p' => ' 😜',
            ' d:' => ' 😜',
            ' :-||' => ' 😠',
            ' :@' => ' 😠',
            ' :-.' => ' 😡',
            ' :-/' => ' 😡',
            ' :/' => ' 😡',
            ' :L' => ' 😡',
            ' :S' => ' 😡',
            ' :\\' => ' 😡',
            ' =/' => ' 😡',
            ' =L' => ' 😡',
            ' =\\' => ' 😡',
            ' :\'(' => ' 😢',
            ' :\'-(' => ' 😢',
            ' ^5' => ' 😤',
            ' ^<_<' => ' 😤',
            ' o/\\o' => ' 😤',
            ' |-O' => ' 😫',
            ' |;-)' => ' 😫',
            ' :###..' => ' 😰',
            ' :-###..' => ' 😰',
            ' D-\':' => ' 😱',
            ' D8' => ' 😱',
            ' D:' => ' 😱',
            ' D:<' => ' 😱',
            ' D;' => ' 😱',
            ' D=' => ' 😱',
            ' DX' => ' 😱',
            ' v.v' => ' 😱',
            ' 8-0' => ' 😲',
            ' :-O' => ' 😲',
            ' :-o' => ' 😲',
            ' :O' => ' 😲',
            ' :o' => ' 😲',
            ' O-O' => ' 😲',
            ' O_O' => ' 😲',
            ' O_o' => ' 😲',
            ' o-o' => ' 😲',
            ' o_O' => ' 😲',
            ' o_o' => ' 😲',
            ' :$' => ' 😳',
            ' #-)' => ' 😵',
            ' :#' => ' 😶',
            ' :&' => ' 😶',
            ' :-#' => ' 😶',
            ' :-&' => ' 😶',
            ' :-X' => ' 😶',
            ' :X' => ' 😶',
            ' :-J' => ' 😼',
            ' :*' => ' 😽',
            ' :^*' => ' 😽',
            ' ಠ_ಠ' => ' 🙅',
            ' *\\0/*' => ' 🙆',
            ' \\o/' => ' 🙆',
            ' :>' => ' 😄',
            ' >.<' => ' 😡',
            ' >:(' => ' 😠',
            ' >:)' => ' 😈',
            ' >:-)' => ' 😈',
            ' >:/' => ' 😡',
            ' >:O' => ' 😲',
            ' >:P' => ' 😜',
            ' >:[' => ' 😒',
            ' >:\\' => ' 😡',
            ' >;)' => ' 😈',
            ' >_>^' => ' 😤',
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = (!is_null(auth())) ? auth()->user() : null;
        return view('shoutbox', ['user' => $user]);
    }

    public function post(Request $request)
    {
        // FormData stringifies null/undefined, so those arrive as literal strings.
        // A blank fp is legitimate: it means the fingerprint script was blocked client-side.
        $fp = trim((string) $request->input('fp', ''));
        if (in_array(strtolower($fp), ['null', 'undefined'], true)) $fp = '';
        $msg = $request->input('message', null);
        $nickname = trim((string) $request->input('nickname', ''));
        if (in_array(strtolower($nickname), ['null', 'undefined'], true)) $nickname = '';
        $user_id = (!is_null($request->user())) ? $request->user()->id : null;
        $active = (!is_null($request->user())) ? 2 : 1;
        $admin_post = $request->input('admin_post', 0);
        $post_active = $active;

        if(is_null($msg) || ($nickname === '' && is_null($user_id))) return ['success' => false, 'msg' => ' Missing parameter!'];
        if(!is_null($user_id)){
            $nickname = $request->user()->name;
            $post_active = 2;
        }
        elseif(strpbrk($nickname, '<>') !== false) return ['success' => false, 'msg' => 'The characters < and > are not allowed in nicknames!'];

        if($fp == "7ea406519a2c2f6b5943e7822cdabb4f"
         || $fp == "d0055250f14a24da48b71e046a21bd14"
         || $fp == "0fd772a0c8088640f94a4e4229e00095"
         || $fp == "c15fca655ad793d947b2478d62e74649"
         || $fp == "18bf9147080862f874a346d8be5a82ab"
         || $fp == "0b5b5fd776a69e9e0df34d8a1950a903"
        || $fp == "8e41c30429b8e368909002504e00d729" // bear
        || $fp == "43111048476bf2ce0b59bcc70d0b5fe8"
        /*
        || $fp == "eb5c7e758aa46050dca275cf4a52e9f6" ||
        $fp == "1c11210e85a5300389ecf33a4fee0342" ||
        $fp == "0e30d84adb7be068e96a1a1deb5aeb8f"
        */
        ){
          $post_active = 0;
        }
        if(!is_null($request->user()) && in_array($request->user()->role, ['a', 's']) && intval($admin_post) === 1) $post_active = 3;
        $global_warning = $request->input('global_warning', 0);
        if(!is_null($request->user()) && in_array($request->user()->role, ['a', 's']) && intval($global_warning) === 1) $post_active = 4;

        $sbp = new ShoutBoxMessage();
        $sbp->user_id = $user_id;
        $sbp->nickname = $nickname;
        $sbp->fp = $fp;
        $sbp->ip = $request->ip();
        $sbp->message = strip_tags($msg);
        $sbp->active = $post_active;
        $sbp->save();

        $visible = [$active, 2, 4];
        if (in_array($request->user()?->role, ['a', 's'], true)) $visible[] = 3; // admin posts
        $posts = ShoutBoxMessage::whereIn('active', $visible)->limit(200)->orderBy('created_at', 'ASC')->with('player')->get();
        // discord webhook
        if(is_null(env('DISCORD_SHOUTBOX_WEBHOOK'))) return ['success' => true, 'msg' => 'Message posted.', 'posts' => $posts];
        $color = (is_null($user_id)) ? "1127128" : "14177041";
        $content = strip_tags(str_replace(["\r\n", "\n"], ["\\n", "\\n"], $msg));
        if(mb_strlen($content) > 120) $content = mb_substr($content, 0, 117) . '...';
        $data = '{"username": "Webhook", "embeds": [{"author": {"name": "'.$nickname.':"},"fields": [{"name": "", "value": "'.$content.'","inline": true}],"color": "'.$color.'"}]}';
        $headers = array('Content-Type: application/json', 'Accept: application/json');
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, env('DISCORD_SHOUTBOX_WEBHOOK'));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($curl);
        curl_close($curl);
        return ['success' => true, 'msg' => 'Message posted.', 'posts' => $posts];
    }

    public function delete(Request $request, ShoutBoxMessage $shoutBoxMessage)
    {
        $shoutBoxMessage->active = 0;
        $shoutBoxMessage->save();
        $action = new Action();
        $action->action = "Shoutbox Message #" . $shoutBoxMessage->id . " deleted.";
        $action->reason = $request->input('reason', "n/a");
        $action->user = Auth::id();
        $action->save();
        return ['success' => true, 'msg' => 'Message deleted.'];
    }

    public function filter(Request $request)
    {
        $offset = $request->input('offset', 0);
        $id = $request->input('mid', false);

        $post_active = 2;
        if(!is_null($request->user()) && in_array($request->user()->role, ['a', 's'])) $post_active = 3;

        if($id){
            $posts = ShoutBoxMessage::where('id', '<', $id - 4)->where(function($q) use ($post_active) {
                $q->whereBetween('active', [1, $post_active])->orWhere('active', 4);
            })->orderBy('id', 'DESC')->limit(9)->with('player')->get();
            return ['success' => true, 'posts' => $posts];
        }

        $posts = ShoutBoxMessage::where(function($q) use ($post_active) {
            $q->whereBetween('active', [1, $post_active])->orWhere('active', 4);
        })->orderBy('id', 'DESC')->limit(200)->offset($offset)->with('player')->get();
        
        // $pposts = []
        // foreach($posts as $post){

        // }
        $posts = $this->map($posts);

        return ['success' => true, 'posts' => $posts];
    }

    public function update(Request $request, ShoutBoxMessage $shoutBoxMessage)
    {
        $msg = $request->input('message', null);
        $admin_post = $request->input('admin_post', 0);
        if(is_null($request->user()) || $request->user()->id !== $shoutBoxMessage->user_id ) return ['success' => false, 'msg' => 'Unauthorized!'];
        elseif(is_null($msg)) return ['success' => false, 'msg' => 'Missing Parameter!'];
        $global_warning = $request->input('global_warning', 0);
        if(in_array($request->user()->role, ['a', 's']) && intval($global_warning) === 1) $shoutBoxMessage->active = 4;
        elseif(in_array($request->user()->role, ['a', 's']) && $admin_post > 0) $shoutBoxMessage->active = 3;
        else $shoutBoxMessage->active = 2;
        $shoutBoxMessage->message = strip_tags($msg);
        $shoutBoxMessage->save();
        // $action = new Action();
        // $action->action = "Shoutbox Message #" . $shoutBoxMessage->id . " updated.";
        // $action->reason = "n/a"; // @TODO: reason handling
        // $action->user = Auth::id();
        // $action->save();
        return ['success' => true, 'msg' => 'Post updated.', 'post' => $shoutBoxMessage];
    }

    private function map($posts){
        return $posts->map(function($p){
            // 1. urls
            // $url = '@(http(s)?)?(://)?(([a-zA-Z])([-\w]+\.)+([^\s\.]+[^\s]*)+[^,.\s])@';
            // $p->message = preg_replace($url, '<a href="http$2://$4" target="_blank" title="$0">$0</a>', $p->message);
            $p->message = nl2br(str_replace(array_keys($this->ascii_emoji), $this->ascii_emoji, $p->message));
            return $p;
        });
    }


    public function map_single(Request $request, ShoutBoxMessage $sbpost){
        // Deleted posts (0) and admin posts (3) only for admins.
        $admin = in_array($request->user()?->role, ['a', 's'], true);
        abort_unless($admin || in_array((int) $sbpost->active, [1, 2, 4], true), 404);
        return ['success' => true, 'post' => $this->map(collect([$sbpost]))->first()];
    }

    public function deleted_view()
    {
        $user = (!is_null(auth())) ? auth()->user() : null;
        if(is_null($user) || !in_array($user->role, ['a', 's'])) return view('shoutbox', ['user' => $user]);
        return view('sbdel', ['user' => $user]);
        
    }

    public function deleted_action(Request $request)
    {
      $user = (!is_null(auth())) ? auth()->user() : null;
      if(is_null($user) || !in_array($user->role, ['a', 's'])) return [ "success" => false, "reason" => "Not allowed!"];
      $msg = ShoutBoxMessage::where("id", "=", $request->input('sbmsg', 0))->first();
      if($msg === null) return [ "success" => false, "reason" => "SB-Message not found!"];
      $msg->active = 1; // @INFO: cannot restore if admin or public message => goes public then
      $msg->save();
      $action = new Action();
      $action->action = "Shoutbox Message #" . $msg->id . " undeleted.";
      $action->reason = $request->input('reason', "n/a");
      $action->user = Auth::id();
      $action->save();
      return [ "success" => true];
    }

    public function deleted_filter(Request $request)
    {
      $user = (!is_null(auth())) ? auth()->user() : null;
      if(is_null($user) || !in_array($user->role, ['a', 's'])) return [ "success" => false, "reason" => "Not allowed!"];
      $page = $request->input('page', 1);
      $pagesize = $request->input('pageSize', 50);
      $sort = $request->input('sort', null);

      $new = (!empty($filters) && $filters['new']) ? 1 : 0;
      $total = ShoutBoxMessage::where('active', "=", 0)->count();

      $query = ShoutBoxMessage::where('active', "=", 0);
      // if(!is_null($sort)) $query->orderBy(
      //   $sort['prop'], (($sort['order'] == 'descending') ? 'DESC' : 'ASC')
      // );
      $query->orderBy("id", "DESC");
      $query->offset(($page - 1) * $pagesize)->limit($pagesize);

      $posts = $query->get()->map(function ($post) use ($user) {
        $p = [];
        $p["id"] = $post->id;
        $p["fp"] = $post->fp;
        $p["nickname"] = $post->nickname;
        $p["message"] = $post->message;
        $p["created_at"] = $post->created_at->toDateTimeString();
        return $p;
      });

      return ['total' => $total, 'data' => $posts, "success" => true];
    }
}
