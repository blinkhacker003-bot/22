<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Helper\helper;
use App\Http\Controllers\Controller;
use App\Models\BettingCrypto2d;
use App\Models\LuckyNumber;
use App\Models\RefundHistory;
use App\Models\SectionCrypto2d;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Models\UserBetCrypto2d;
use App\Models\UserReferHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardCrypto2dController extends Controller
{
    public function dashboard()
    {
        $sections = SectionCrypto2d::all();
        return view("super_admin.dashboard_crypto_2d.index")->with([
            'sections' => $sections
        ]);
    }

    public function clearance(Request $request)
    {
        $date = $request->date;
        $section = $request->section;
        // Category_id: 3, Crypto 2D
        $luckynumbers = LuckyNumber::where('section', $section)->where('category_id', 3)->where('create_date', $date)->select('read')->get();
        $approves = LuckyNumber::where('section', $section)->where('category_id', 3)->where('create_date', $date)->where('approve', 1)->select('approve')->get();

        $luckynumber = '';
        foreach ($luckynumbers as $luckynumber) {
            $luckynumber = $luckynumber->read;
        }

        $approve = '';
        foreach ($approves as $approve) {
            $approve = $approve->approve;
        }

        $now = Carbon::now()->toTimeString();
        $get_section = date("H:i:s", strtotime($section));
        if ($get_section > $now) {
            $time_check = 'open';
        } else {
            $time_check = 'close';
        }

        return [
            'section' => $section,
            'time_check' => $time_check,
            'lucky_number_read' => $luckynumber,
            'approve' => $approve,
        ];
    }

    public function clearance_money(Request $request)
    {
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $password = SuperAdmin::findOrFail($super_admin_id)->password;
        if (Hash::check($request->password, $password)) {
            // Category_id: 3, Crypto 2D
            $change_read = LuckyNumber::where('section', $request->section)->where('category_id', 3)->where('create_date', $request->date)->first();
            if (isset($change_read)) {
                $change_read->read = 1;
                $change_read->save();
            }

            $total_status = UserBetCrypto2d::where('date', $request->date)->where('section', $request->section)->where('win', 1)->get();
            foreach ($total_status as $status) {
                $status->reward = 1;
                $status->claim = 1;
                $status->save();

                $user = User::where('id', $status->user_id)->first();
                $user->balance += $status->reward_amount;
                $user->save();
            }
            return redirect('super_admin/dashboard_c2d')->with('flash_message', $request->section . ' Clearance Success');
        } else {
            return redirect('super_admin/dashboard_c2d')->with('error_message', 'Your password incorrect');
        }
    }

    public function refund_money(Request $request)
    {
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $password = SuperAdmin::findOrFail($super_admin_id)->password;
        if (Hash::check($request->password, $password)) {

            $user_bets = UserBetCrypto2d::with('bettings_c2d')->where('section', $request->section)->where('date', $request->date)->get();
            foreach ($user_bets as $user_bet) {

                $refund_history = new RefundHistory();
                $refund_history->user_id = $user_bet->user_id;
                $refund_history->section = $user_bet->section;
                $refund_history->total_amount = $user_bet->total_amount;
                $refund_history->total_bet = $user_bet->total_bet;
                $refund_history->date = $user_bet->date;
                $refund_history->save();

                $user = User::find($user_bet->user_id);
                $user->balance = $user->balance + $user_bet->total_amount;
                $user->update();

                foreach ($user_bet->bettings_c2d as $betting) {
                    $betting = BettingCrypto2d::find($betting->id);
                    $betting->delete();
                }

                $user_bet = UserBetCrypto2d::find($user_bet->id);
                $user_bet->bettings_c2d()->detach();
                $user_bet->delete();

                $user_refunds = UserReferHistory::where('section', $request->section)->where('type', 'C2D')->whereDate('created_at', $request->date)->get();
                foreach ($user_refunds as $user_refund) {
                    $user_refund = UserReferHistory::find($user_refund->id);
                    $user_refund->delete();
                }
            }
            return redirect('super_admin/dashboard_c2d')->with('flash_message', $request->section . ' Refund Success');
        } else {
            return redirect('super_admin/dashboard_c2d')->with('error_message', 'Your password incorrect');
        }
    }

    public function time_statics(Request $request)
    {
        $time = $request->time;
        $date = $request->date;
        $diffWithGMT = 6 * 60 * 60 + 30 * 60; // GMT + 6:30 ( Myanmar Time Zone )
        $curdate = gmdate('Y-m-d', time() + $diffWithGMT);
        if ($date !== null) {
            return helper::dashboard_c2d_section($time, $date);
        }
        return helper::dashboard_c2d_section($time, $curdate);
    }

    public function daily_statics(Request $request)
    {
        $date = $request->date;
        $diffWithGMT = 6 * 60 * 60 + 30 * 60; // GMT + 06:30 ( Myanmar Time Zone )
        $curdate = gmdate('Y-m-d', time() + $diffWithGMT);
        if ($date !== null) {
            return helper::daily_statics_c2d($date);
        }
        return helper::daily_statics_c2d($curdate);
    }

    public function bet_slips(Request $request)
    {
        $bet_slips = [];
        $date = $request->date;
        $section = $request->section;
        $user_bets = UserBetCrypto2d::where('section', $section)->where('date', $date)->get();
        foreach ($user_bets as $user_bet) {

            if (isset($user_bet->user->super_admin->name)) {
                $agent_name = $user_bet->user->super_admin->name;
            }
            if (isset($user_bet->user->senior_agent->name)) {
                $agent_name = $user_bet->user->senior_agent->name;
            }
            if (isset($user_bet->user->master_agent->name)) {
                $agent_name = $user_bet->user->master_agent->name;
            }
            if (isset($user_bet->user->agent->name)) {
                $agent_name = $user_bet->user->agent->name;
            }

            $bet = [
                "user_name" => $user_bet->user->name,
                "agent_name" => $agent_name,
                "section" => $user_bet->section,
                "total_amount" => $user_bet->total_amount,
                "total_bet" => $user_bet->total_bet,
                "date" => $user_bet->date,
                "action" => $user_bet->id,
            ];
            array_push($bet_slips, $bet);
        }
        return $bet_slips;
    }

    public function daily_bet_slips(Request $request)
    {
        $bet_slips = [];
        $date = $request->date;
        $user_bets = UserBetCrypto2d::whereDate('date',$date)->get();
        foreach($user_bets as $user_bet){

            if (isset($user_bet->user->super_admin->name)) {
                $agent_name = $user_bet->user->super_admin->name;
            }
            if (isset($user_bet->user->senior_agent->name)) {
                $agent_name = $user_bet->user->senior_agent->name;
            }
            if (isset($user_bet->user->master_agent->name)) {
                $agent_name = $user_bet->user->master_agent->name;
            }
            if (isset($user_bet->user->agent->name)) {
                $agent_name = $user_bet->user->agent->name;
            }

            $bet = [
                "user_name" => $user_bet->user->name,
                "agent_name" => $agent_name,
                "section" => $user_bet->section,
                "total_amount" => $user_bet->total_amount,
                "total_bet" => $user_bet->total_bet,
                "date" => $user_bet->date,
                "action" => $user_bet->id,
            ];
            array_push($bet_slips,$bet);
        }
        return $bet_slips;
    }
}
