<?php

namespace App\Http\Controllers\SuperAdmin;

use Carbon\Carbon;
use App\Models\Game;
use App\Models\User;
use App\Models\GameCategory;
use App\Models\GameProvider;
use Illuminate\Http\Request;
use App\Models\BettingHistory;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\ClaimGamerReferHistory;
use Illuminate\Support\Facades\Http;
use App\Models\ProviderMinimumAmount;
use Illuminate\Support\Facades\Log;

class GameController extends Controller
{

    public function dashboard(Request $request)
    {
        if($request->start_date){
            $start = $request->start_date;
        }else{
            $start = Carbon::now()->subDays(29);
        }

        if($request->end_date){
            $end = $request->end_date;
        }else{
            $end = Carbon::now();
        }

        
        $users=User::all();
        foreach ($users as $user) {
            $usercode[]=$user->user_code;
        }
       
        $game_bets = BettingHistory::whereBetween('date', [$start." 00:00:00", $end." 23:59:59"])->whereIn('username',$usercode)->get();

        $action_user = BettingHistory::groupBy('username')
        ->selectRaw('count(*) as total, username')
        ->whereIn('username',$usercode)
        ->whereBetween('date', [$start." 00:00:00", $end." 23:59:59"])
        ->get();

        $total_user = User::get();

        $ban = User::where('block', 1)->get();

        return view('super_admin.game.dashboard', compact('game_bets','action_user','total_user','ban'));
    }

    public function index()
    {
        return view('super_admin.game.index');
    }

    public function games(Request $request){
        if ($request->ajax()) {
            $provider_id = $request->query('provider_id');
            $category_id = $request->query('category_id');
            if($provider_id === null && $category_id === null){
                $data = DB::table('games')->select('*')->where('provider_id', 1)->where('category_id', 1)->get();
            } else {
                $data = DB::table('games')->select('*')->where('provider_id', $provider_id)->where('category_id', $category_id)->get();
            }
            return Datatables::of($data)->make(true);
        }
    }

    public function game_click(Request $request){
        $cat_id = $request->query('category_id');
        $pro_id = $request->query('provider_id');
        return view('super_admin.game.game-page', compact('cat_id', 'pro_id'));
    }

    public function getPronCat(){
        $category = GameCategory::get();
        $provider = GameProvider::get();

        return response()->json([
            "message" => "success",
            "data" => [
                "category" => $category,
                "provider" => $provider
            ],
        ],200);
    }

    public function displaycontrol(Request $request, $id)
    {
        $req = $request->request_name;
        $status=  $request->status;
        $find = Game::where('id', $id)->first();
        if(!empty($find)){
            if($req === "hot"){
                $find->is_hot = $status;
            } elseif($req === "new"){
                $find->is_new = $status;
            } elseif($req === "active"){
                $find->active = $status;
            }
            $find->save();

            return response()->json([
                "message" => "success",
                "data" => $find
            ],200);
        }
        return response()->json([
            "message" => "no data."
        ]);
    }

    public function gameSetting()
    {
        $providers = GameProvider::all();
        $provider_amounts = ProviderMinimumAmount::all();
        return view('super_admin.game.setting', compact('providers', 'provider_amounts'));
    }

    public function providerStatus(Request $request)
    {
        $provider_id = $request->provider_id;
        $status = $request->status;

        $provider = GameProvider::where('id', $provider_id)->first();
        $provider->active = $status;
        $provider->save();

        if ($provider->active == 0) {
            Game::where('provider_id', $provider_id)->update(['active' => 1]);
        }else{
            Game::where('provider_id', $provider_id)->update(['active' => 0]);
        }

        return response()->json([
            'message' => 'provider active changed'
        ], 200);
    }

    public function providerOverall(Request $request)
    {
        $providers = GameProvider::all();
        foreach ($providers as $value) {
            $value->active = $value->active == 1 ? 0 : 1;
            $value->save();

            if ($value->active == 0) {
                Game::where('provider_id', $value->id)->update(['active' => 1]);
            }else{
                Game::where('provider_id', $value->id)->update(['active' => 0]);
            }
        }

        return redirect()->back()->with('flash_message', 'All Provider Active Changed');
    }

    public function updateProviderAmount(Request $request, $id)
    {
        $provider_amount = ProviderMinimumAmount::findOrfail($id);
        $provider_amount->provider_id = $provider_amount->provider_id;
        $provider_amount->minimum_amount = $request->minimum_amount;
        $provider_amount->save();

        return redirect()->back()->with('flash_message', 'Provider Minimum Amount Updated');
    }

    public function createGame()
    {
        $providers = GameProvider::all();
        return view('super_admin.game.create-game', compact('providers'));
    }

    public function createProvider(Request $request)
    {
        $name = $request->name;
        $p_code = $request->p_code;

        $provider = new GameProvider();
        $provider->name = $name;
        $provider->p_code = $p_code;
        if($request->hasFile('img')){
            $image = $request->file('img');
            $image_name = $image->getClientOriginalName();
            $image->move(public_path('/storage/providers'),$image_name);

            $image_path = "storage/providers/" . $image_name;
            $provider->img = $image_path;
        }
        $provider->save();

        return redirect()->back()->with('flash_message', 'Provider Created');
    }

    public function gameAdd(Request $request)
    {
        $p_code = $request->provider;
        $provider = GameProvider::where('p_code', $p_code)->first();

        $operator_code = 'icmk';
        $md = strtoupper(md5($operator_code . $p_code . 'ce6f73f30d79fda780c9d2a82997b09c'));
        $response = Http::get('http://gsmd.336699bet.com/getGameList.aspx?operatorcode=' . $operator_code . '&providercode=' . $p_code . '&Lang=en-US&reformatJson=yes&signature=' . $md);
        $jsonData = $response->json();
        if($jsonData['errCode'] === '0'){
            $lists = $jsonData['gamelist'];
            $j_decode = json_decode($lists, true);
            foreach($j_decode as $decode){
                $game = new Game();
                $game->g_code = $decode['g_code'];
                $game->provider_id = $provider->id;
                $game->category_id = check_category($decode['p_type']);
                $game->html_type = $decode['h5'];
                $game->img = $decode['imgFileName'];
                $game->name = $decode['gameName']['gameName_enus'];
                $game->save();
            }
        }

        return redirect()->back()->with('flash_message', 'Game Created');
    }

    public function claim_refer_game_history(Request $request)
    {
        if($request->start_date){
            $start = $request->start_date;
        }else{
            $start = Carbon::now();
            $start = $start->format('Y-m-d');
        }

        if($request->end_date){
            $end = $request->end_date;
        }else{
            $end = Carbon::now();
            $end = $end->format('Y-m-d');
        }

        $claims = ClaimGamerReferHistory::orderBy('id', 'DESC')->whereBetween('created_at', [$start." 00:00:00", $end." 23:59:59"])->get();
        return view('super_admin.player_list.claim_game_refer_history', compact('claims'));
    }
}
