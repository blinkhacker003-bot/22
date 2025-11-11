<?php

namespace App\Http\Controllers\SuperAdmin;

use Carbon\Carbon;
use App\Helper\Sma;
use App\Models\TwoD;
use App\Models\User;
use App\Helper\helper;
use App\Models\Betting;
use App\Models\Section;
use App\Models\UserBet;
use App\Events\ClaimBox;
use App\Models\SuperAdmin;
use App\Models\LuckyNumber;
use Illuminate\Http\Request;
use App\Helper\HolidayHelper;
use App\Models\LotteryOffDay;
use App\Models\RefundHistory;
use App\Helper\republicFunction;
use App\Models\UserReferHistory;
use App\Models\CommissionHistory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $two_ds = TwoD::all();
        $sections = Section::where("is_open", 1)->get();

        return view('super_admin.dashboard.index', compact('two_ds', 'sections'));
    }

    public function time_statics(Request $request)
    {
        $time = $request->time;
        $date = $request->date;
        $diffWithGMT = 6 * 60 * 60 + 30 * 60;
        $curdate = gmdate('Y-m-d', time() + $diffWithGMT);
        if ($date !== null) {
            return helper::dashboard_section($time, $date);
        }
        return helper::dashboard_section($time, $curdate);
    }

    public function daily_statics(Request $request)
    {
        $date = $request->date;
        $diffWithGMT = 6 * 60 * 60 + 30 * 60;
        $curdate = gmdate('Y-m-d', time() + $diffWithGMT);
        if ($date !== null) {
            return helper::daily_statics($date);
        }
        return helper::daily_statics($curdate);
    }

    public function recordlists(Request $request, $req)
    {
        $diffWithGMT = 6 * 60 * 60 + 30 * 60;
        if ($req === "daily") {
            return helper::spadmin_daily_pay_record($request->date, $request->column);
        } else {
            return helper::spadmin_section_pay_record($request->date, $request->column, $request->time, $request->id);
        }
    }
    // payment_statement_query_start
    public function superadminPaymentStatement(Request $request, $req)
    {
        $user = 'super_admin';
        if ($req === "daily") {
            return republicFunction::dailyPaymentStatement($request->date, $request->column, $user);
        } else if ($req === "section") {
            return republicFunction::dailyPaymentStatementPerSection($request->date, $request->column, $user, $request->time, $request->id);
        }
    }

    public function smaAgentPaymentStatement(Request $request, $req)
    {
        $user = $request->who;
        if ($req === "daily") {
            return republicFunction::dailyPaymentStatement($request->date, $request->column, $user, $request->sma_id);
        } else if ($req === "section") {
            return republicFunction::dailyPaymentStatementPerSection($request->date, $request->column, $user, $request->time, $request->id, $request->sma_id);
        }
    }

    // public function masterAgentPaymentStatement(Request $request, $req){
    //     $user = 'master_agent';
    //     if($req === "daily"){
    //         return republicFunction::dailyPaymentStatement($request->date, $request->column, $user, $request->id);
    //     } else if($req === "section") {
    //         return republicFunction::dailyPaymentStatementPerSection($request->date, $request->column, $request->time, $request->id);
    //     }
    // }

    // public function agentPaymentStatement(Request $request, $req){
    //     $user = 'agent';
    //     if($req === "daily"){
    //         return republicFunction::dailyPaymentStatement($request->date, $request->column, $user, $request->id);
    //     } else if($req === "section") {
    //         return republicFunction::dailyPaymentStatementPerSection($request->date, $request->column, $request->time, $request->id);
    //     }
    // }
    // payment_statement_query_end
    public function clearance(Request $request)
    {
        $date = $request->date;
        $section = $request->section;
        // category: 1, Thai 2D
        $luckynumbers = LuckyNumber::where('section', $section)->where('category_id', 1)->where('create_date', $date)->select('read')->get();
        $approves = LuckyNumber::where('section', $section)->where('category_id', 1)->where('create_date', $date)->where('approve', 1)->select('approve')->get();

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

    public function check_password(Request $request)
    {
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $password = SuperAdmin::findOrFail($super_admin_id)->password;
        if (Hash::check($request->password, $password)) {
            // Category_id: 2, 2D
            $change_read = LuckyNumber::where('section', $request->section)->where('category_id', 1)->where('create_date', $request->date)->first();
            if ($change_read) {
                $change_read->read = 1;
                $change_read->save();
            }

            $total_status = UserBet::where('date', $request->date)->where('section', $request->section)->where('win', 1)->get();
            foreach ($total_status as $status) {
                $status->reward = 1;
                $status->claim = 1;
                $status->save();

                $user = User::where('id', $status->user_id)->first();
                $user->balance += $status->reward_amount;
                $user->save();
            }
            return redirect('super_admin/dashboard')->with('flash_message', $request->section . ' Clearance Success');
        } else {
            return redirect('super_admin/dashboard')->with('error_message', 'Your password incorrect');
        }
    }

    public function bet_slips(Request $request)
    {
        $bet_slips = [];
        $date = $request->date;
        $section = $request->section;
        $user_bets = UserBet::where('section', $section)->where('date', $date)->get();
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
                "date" => date('d-M-Y H:i:s', strtotime($user_bet->created_at)),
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
        $user_bets = UserBet::whereDate('date', $date)->get();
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
                "date" => date('d-M-Y H:i:s', strtotime($user_bet->created_at)),
                "action" => $user_bet->id,
            ];
            array_push($bet_slips, $bet);
        }
        return $bet_slips;
    }

    public function check_ref_password(Request $request)
    {
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $password = SuperAdmin::findOrFail($super_admin_id)->password;
        if (Hash::check($request->password, $password)) {

            $user_bets = UserBet::with('bettings')->where('section', $request->section)->where('date', $request->date)->get();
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

                foreach ($user_bet->bettings as $betting) {
                    $betting = Betting::find($betting->id);
                    $betting->delete();
                }

                $user_bet = UserBet::find($user_bet->id);
                $user_bet->bettings()->detach();
                $user_bet->delete();

                $com_user_bets = CommissionHistory::where('bet_slip_id', $user_bet->id)->get();
                foreach ($com_user_bets as $commission) {
                    $commission = CommissionHistory::find($commission->id);
                    $commission->delete();
                }

                $user_refunds = UserReferHistory::where('section', $request->section)->where('type', '2D')->whereDate('created_at', $request->date)->get();
                foreach ($user_refunds as $user_refund) {
                    $user_refund = UserReferHistory::find($user_refund->id);
                    $user_refund->delete();
                }
            }
            return redirect('super_admin/dashboard')->with('flash_message', $request->section . ' Refund Success');
        } else {
            return redirect('super_admin/dashboard')->with('error_message', 'Your password incorrect');
        }
    }
}
