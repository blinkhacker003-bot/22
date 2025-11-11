<?php

namespace App\Http\Controllers\SuperAdmin;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Agent;
use App\Helper\helper;
use App\Models\AgentWidthdraw;
use App\Invoker\invokeAll;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\AgentWidthdrawRequest;

class AgentWidthdrawController extends Controller
{
    public function index(Request $request)
    {
        if($request->start_date){
            $start = $request->start_date;
        }else{
            $start = Carbon::now()->subDays(1);
        }

        if($request->end_date){
            $end = $request->end_date;
        }else{
            $end = Carbon::now();
        }

        $AgentWidthdraws = AgentWidthdraw::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->get();
        foreach($AgentWidthdraws as $AgentWidthdraw){
            $AgentWidthdraw->read = 1;
            $AgentWidthdraw->save();
        }

        if($request->status){
            $AgentWidthdraws = AgentWidthdraw::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('status', $request->status)->get();
        }

        if($request->payment){
            $AgentWidthdraws = AgentWidthdraw::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('payment_id', $request->payment)->get();
        }

        if($request->status && $request->payment){
            $AgentWidthdraws = AgentWidthdraw::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('status', $request->status)->where('payment_id', $request->payment)->get();
        }

        $payments = AgentWidthdraw::select(DB::raw('count(*) as user_count, payment_id'))->groupBy('payment_id')->get();

        return view('super_admin.agentwidthdraw.index', compact('AgentWidthdraws', 'payments'));
    }

    public function agentwidthdrawConfirm(Request $request, $id)
    {
        if (!empty($request->AgentWidthdraw_password)) {
            $admin = Auth::guard('super_admin')->user();

            if (Hash::check($request->AgentWidthdraw_password, $admin->password)) {
                $agentwidthdraw = AgentWidthdraw::findOrFail($id);
                $agentwidthdraw->status = "Approve";
                $agentwidthdraw->update();

                //alert noti for user
                $title = 'Agent widthedraw Approved';
                invokeAll::userAlertNoti($title, $agentwidthdraw->amount.' MMK Transfer From Admin', $agentwidthdraw->user_id);

                return redirect()->back()->with('flash_message', 'Approve');
            }else{
                return redirect()->back()->with('error_message', 'Incorrect your password');
            }
        } else {
            return redirect()->back()->with('error_message', 'Please enter your password');
        }

    }

    public function agentwidthdrawReject(Request $request, $id)
    {
        if (!empty($request->AgentWidthdraw_reject_password)) {
            $admin = Auth::guard('super_admin')->user();

            if (Hash::check($request->AgentWidthdraw_reject_password, $admin->password)) {
                $agentwidthdraw = AgentWidthdraw::findOrFail($id);
                $agentwidthdraw->status = "Reject";
                $agentwidthdraw->message = $request->message;
                $agentwidthdraw->update();

                $agent = Agent::findOrFail($request->agent_id);
                $agent->commission = $agent->commission + $request->amount;
                $agent->update();

                //alert noti for user
                $title = 'agentwidth Reject';
                invokeAll::userAlertNoti($title, $request->message, $agentwidthdraw->agent_id);

                return redirect()->back()->with('flash_message', 'Reject');
            } else {
                return redirect()->back()->with('error_message', 'Incorrect your password');
            }

        } else {
            return redirect()->back()->with('error_message', 'Please enter your password');
        }

    }

    public function cash_out($id)
    {
        $user = User::findOrFail($id);
        $payments = PaymentMethod::where('status',0)->get();
        return view('super_admin.cash_out.cash_out_create',compact('user','payments'));
    }

    public function cash_out_create($id, AgentWidthdrawRequest $request)
    {
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $user = User::findOrFail($id);
        $balance = $user->balance;

        if($request->amount <= $balance){
            $balance = $user->balance;
            $user->balance = $balance - $request->amount;
            $user->update();

            $datetime = helper::currentDateTime();
            $cash_out = new AgentWidthdraw();
            $cash_out->user_id = $id;
            $cash_out->payment_id = $request->payment_id;
            $cash_out->status = "Approve";
            $cash_out->amount = $request->amount;
            $cash_out->account_name = $request->account_name ? $request->account_name : $user->name;
            $cash_out->user_phone = $request->user_phone ? $request->user_phone : $user->phone;
            $cash_out->old_amount = $balance;
            $cash_out->super_admin_id = $super_admin_id;
            $cash_out->date = $datetime['date'];
            $cash_out->time = $datetime['time'];
            $cash_out->save();
            return redirect('super_admin/user')->with('flash_message','Success Cash Out');
        }else{
            return redirect("super_admin/cash_out/$id")->with('error_message','Over Cash Out Limit');
        }
    }

    public function cash_out_history($id)
    {
        $AgentWidthdraws = AgentWidthdraw::where('user_id',$id)->orderBy('created_at', 'desc')->get();
        return view('super_admin.cash_out.cash_out_history',compact('AgentWidthdraws'));
    }
}
