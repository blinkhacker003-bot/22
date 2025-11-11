<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\User;
use App\Models\ThreeD;
use App\Invoker\invoke3D;
use App\Models\Betting3d;
use App\Models\Section3d;
use App\Models\UserBet3d;
use App\Models\SuperAdmin;
use App\Models\LuckyNumber;
use Illuminate\Http\Request;
use App\Models\RefundHistory;
use App\Models\OverAllSetting;
use App\Models\NumberSetting3d;
use App\Models\UserReferHistory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\BetDate3DHistroy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Dashboard3dController extends Controller
{
    public function dashboard_3d(Request $request)
    {
        $get_section_3d = invoke3D::getSection3D(date('d'));
        $hist_month = date('m');
        $now = date('d');
        if ($now > $get_section_3d) {
            if ($hist_month < 12) {
                $hist_month = $hist_month + '1';
            }
        } else {
            $hist_month = $hist_month;
        }
        if ($hist_month == 12 && $now > $get_section_3d) {
            $hist_month= 01;
            $hist_year = date('Y') + 1;
        } else {
            $hist_year = date('Y');
        }
        if ($request->date) {
            $get_section_3d = date('d', strtotime($request->date));
            $hist_month = date('m', strtotime($request->date));
            $hist_year = date('Y', strtotime($request->date));
        }
        $bet_slips = UserBet3d::where('bet_date', $hist_year . '-' . $hist_month . '-' . $get_section_3d)->get();

        return view('super_admin.dashboard.index_3d', compact('get_section_3d', 'hist_month', 'hist_year', 'bet_slips'));
    }

    public function grant_numbers_3d(Request $request)
    {
        $bet_date = $request->year.'-'.$request->month.'-'.$request->date3d;
        $res = [];
        $numbers = invoke3D::numbers();
        $queries = UserBet3d::where('bet_date', $bet_date)->with('bettings_3d')->get();

        if($queries->count() > 0){

            foreach($numbers as $num){

                $overall = OverAllSetting::first();
                $betting_amount = Betting3d::where('bet_date', $bet_date)->where('bet_number', $num->bet_number)->sum('amount');

                array_push($res, [
                    "id" => $num->id,
                    "bet_number" => $num->bet_number,
                    "amount" => (int) $betting_amount
                ]);

            }

            return response()->json([
                "message" => "success",
                "status" => "open",
                "data" => $res
            ]);

        }else{
            foreach($numbers as $num){
                array_push($res, [
                    "id" => $num->id,
                    "bet_number" => $num->bet_number,
                    "amount" => 0
                ]);
            }
            return response()->json([
                "message" => "success",
                "status" => "open",
                "data" => $res
            ]);
        }

    }

    public function time_statics_3d(Request $request)
    {
        $res = [];
        $amt = [];
        $bet_date = $request->year.'-'.$request->month.'-'.$request->date3d;
        $bet_amounts = UserBet3d::where('bet_date', $bet_date)->sum('total_amount');
        $reward_amounts = UserBet3d::where('bet_date', $bet_date)->sum('reward_amount');

        $bet_counts = Betting3d::where('bet_date', $bet_date)->get();

        if($bet_counts->count() > 0){
            foreach($bet_counts as $count){
                $key = $count->bet_number ;
                    if (isset($res[$key])){
                        if ($res[$key]['bet_number'] === $count->bet_number){
                            $res[$key]['amount'] += $count->amount;
                        }
                    } else {
                        $res[$key] = $count;
                    }
            }

            $r_key = array_values($res);
            foreach($r_key as $k){
                array_push($amt, [
                    "amount" => (float) $k['amount'],
                    "bet_number" => $k['bet_number']
                ]);
            }
            $total_bet_numbers = count( $r_key);
            $max_bet_amount = max($amt);
        } else {
            $total_bet_numbers = 0;
            $max_bet_amount = 0;
        }

        $user_refer_history = UserReferHistory::where('bet_date_3d', $bet_date)->where('type', '3D')->sum('amount');
        $user_refer = (float) $user_refer_history;

        $sum_cost = $reward_amounts + $user_refer;
        if($sum_cost > 0){
            $profit = $bet_amounts - $sum_cost;
        } else {
            $profit = $bet_amounts;
        }


        $lucky = LuckyNumber::where('create_date', $bet_date)->where('approve', 1)->where('category_id', 2)->first();
        if(!empty($lucky)){
            $luck = $lucky->lucky_number;
        } else {
            $luck = '-';
        }

        return response()->json([
            "all_bet_amounts" => (float) $bet_amounts,
            "total_reward" => (float) $reward_amounts,
            "user_refer_total" => $user_refer,
            "profit" => $profit,
            "total_bet_number" => $total_bet_numbers,
            "most_amount_number" => $max_bet_amount,
            "lucky_number" => $luck,
        ]);

    }

    public function single_detail_3d(Request $request)
    {
        $final = [];
        $number = $request->number;
        $bet_date = $request->year.'-'.$request->month.'-'.$request->date3d;

        $arr = [
            [
            "id" => 'super_admin_id',
            "model" => 'super_admins'
            ],
        ];

        $bettings_3d = Betting3d::where('bet_date', $bet_date)->where('bet_number', $number)->with('user_bets_3d')->get();
        if($bettings_3d->count() > 0){
            foreach($bettings_3d as $bettings_3d){
                foreach($bettings_3d->user_bets_3d as $bet){
                    $ub = UserBet3d::where('id',$bet->id)->with('user')->first();
                    foreach($arr as $r){
                        $parentid = $r['id'];
                        if($ub->user->$parentid){
                            $find_parent = DB::table($r['model'])->where('id', $ub->user->$parentid)->first();
                            $bt = [
                                "amount" => $bettings_3d->amount,
                                "user_id" => $ub->user->id,
                                "name" => $ub->user->name,
                                "agent" => $find_parent->name
                            ];
                            array_push($final,$bt);
                        }
                    }
                }
            }
        }

        return $final;

    }

    public function hot_block_3d(Request $request)
    {
        $sections = NumberSetting3d::whereMonth('created_at', $request->month)->get();
        $hot_numbers = $sections->where('type', 'hot')->toArray();
        $hot_data = [];
        foreach($hot_numbers as $hn)
        {
            $n_array = [
                'hot_number' => $hn['hot_number'] != '-' && $hn['hot_number'] != null ? explode(',', $hn['hot_number']) : [],
                'amount' => $hn['hot_amount'] != null ? $hn['hot_amount'] : []
            ];
            array_push($hot_data, $n_array);
        }

        $block_numbers = $sections->where('type', 'block')->toArray();
        $block_data = [];
        foreach($block_numbers as $bn)
        {
            $n_array = [
                'block_number' => $bn['block_number'] != null ? explode(',', $bn['block_number']) : []
            ];
            array_push($block_data, $n_array);
        }

        return response()->json([
            'status' => 200,
            'message' => 'success',
            'data' => [
                'hot' => $hot_data,
                'block' => $block_data
            ]
        ]);
    }

    public function clearance_3d(Request $request)
    {
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $password = SuperAdmin::findOrFail($super_admin_id)->password;
        if(Hash::check($request->password , $password)){

            $bet_date = $request->year.'-'.$request->month.'-'.$request->date3d;
            $change_read = LuckyNumber::where('create_date', $bet_date)->where('category_id', 2)->firstOrFail();
            $change_read->read = 1;
            $change_read->save();

            $total_status = UserBet3d::where('bet_date', $bet_date)->where('date_3d', $request->date3d)->where('win', 1)->get();
            foreach($total_status as $status){
                $status->reward = 1;
                // $status->claim = 1;
                $status->save();

                $user = User::where('id', $status->user_id)->first();
                $user->balance += $status->reward_amount;
                $user->save();
            }

            $bet_date_3d_his = new BetDate3DHistroy;
            $bet_date_3d_his->date_3d = $request->date3d;
            $bet_date_3d_his->bet_date = $bet_date;
            $bet_date_3d_his->all_bet_amount = $request->all_bet_amount;
            $bet_date_3d_his->total_reward = $request->total_reward;
            $bet_date_3d_his->profit = $request->profit;
            $bet_date_3d_his->agent_referral = $request->user_refer_total;
            $bet_date_3d_his->lucky_number = $request->lucky_number;
            $bet_date_3d_his->save();

            //number setting 3d or hot block 3d delete
            NumberSetting3d::truncate();
            return redirect()->back()->with('flash_message', 'Clearance Success: ' . $bet_date);
        }else{
            return redirect()->back()->with('error_message', 'Your password incorrect');
        }
    }

    public function clearance_status_3d(Request $request)
    {
        $date = $request->year.'-'.$request->month.'-'.$request->date3d;
        // Category_id: 2, 3D
        $check_date = LuckyNumber::where('create_date', $date)->where('category_id', 2)->first();
        $approve = LuckyNumber::where('create_date', $date)->where('category_id', 2)->where('approve', 0)->where('read', 0)->first();
        $read = LuckyNumber::where('create_date', $date)->where('category_id', 2)->where('read', 1)->where('approve', 1)->first();

        if($check_date){
            if($approve){
                $status = 'yes';
            }elseif($read){
                $status = 'yes';
            }
            else{
                $status = 'no';
            }
        }else{
            $status = 'yes';
        }
        return $status;
    }

    public function refund_3d(Request $request)
    {
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $password = SuperAdmin::findOrFail($super_admin_id)->password;
        if(Hash::check($request->password , $password)){

            $bet_date = $request->year.'-'.$request->month.'-'.$request->date3d;
            $user_bets = UserBet3d::with('bettings_3d')->where('bet_date', $bet_date)->get();
            foreach($user_bets as $user_bet){

                $refund_history = new RefundHistory();
                $refund_history->user_id = $user_bet->user_id;
                $refund_history->section = $user_bet->date_3d;
                $refund_history->total_amount = $user_bet->total_amount;
                $refund_history->total_bet = $user_bet->total_bet;
                $refund_history->date = $user_bet->date;
                $refund_history->save();

                $user = User::find($user_bet->user_id);
                $user->balance = $user->balance + $user_bet->total_amount;
                $user->update();

                foreach($user_bet->bettings_3d as $betting){
                    $betting = Betting3d::find($betting->id);
                    $betting->delete();
                }

                $user_bet = UserBet3d::find($user_bet->id);
                $user_bet->bettings_3d()->detach();
                $user_bet->delete();

                $user_refunds = UserReferHistory::where('bet_date_3d', $bet_date)->get();
                foreach($user_refunds as $user_refund){
                    $user_refund = UserReferHistory::find($user_refund->id);
                    $user_refund->delete();
                }
            }
            return redirect()->back()->with('flash_message', 'Refund Success: ' . $bet_date);
        }else{
            return redirect()->back()->with('error_message', 'Your password incorrect');
        }
    }

}
