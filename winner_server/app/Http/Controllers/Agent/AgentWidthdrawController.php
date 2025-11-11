<?php

namespace App\Http\Controllers\Agent;

use Carbon\Carbon;
use App\Models\Agent;
use App\Models\PaymentMethod;
use App\Models\AgentWidthdraw;
use App\Helper\helper;
use App\Models\Setting;
use App\Invoker\invokeAll;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AgentWidthdrawController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createwidthdraw()
    {
        $auth_id = Auth::guard('agent')->user()->id;
        $agent = Agent::find($auth_id);
        $payments =PaymentMethod::get();
        return view('agent.referaluser.createwidthdraw',compact('agent','payments'));
    }
    
    public function storewidthdraw(Request $request)
        {
         
            $this->validate($request, [
                'agent_id' => 'required',
                'payment_id' => 'required',
                'amount' => 'required|numeric',
                'password' => 'required'
            ]);
           
            $agent = Agent::where('id', $request->agent_id)->first();
            
    
            if ($agent) {
                $agentWidthdraw_minimum_amount = Setting::where('key', 'cash_out_minimum_amount')->first();
    
                if ($request->amount >= $agentWidthdraw_minimum_amount->value ?? 0) {
                    if ($request->amount <= $agent->commission) {
                        $datetime = helper::currentDateTime();
    
                        $widthdraw = new AgentWidthdraw();
                        $widthdraw->agent_id = $request->agent_id;
                        $widthdraw->payment_id = $request->payment_id;
                        $widthdraw->account_name = $request->name ? $request->name : $agent->name;
                        $widthdraw->user_phone = $request->phone ? $request->phone : $agent->phone;
                        $widthdraw->amount = $request->amount;
                        $widthdraw->old_amount = $agent->commission;
                        $widthdraw->date = $datetime['date'];
                        $widthdraw->time = $datetime['time'];
                        $widthdraw->save();
    
                        $agent->commission = $agent->commission - $request->amount;
                        $agent->update();
    
                        //alert noti for all admin
                        $body = 'agent Cash Out';
                        invokeAll::adminAlertNoti($body);
                        return redirect('agent/agentwidthdraw')->with('success','widthdraw request success');
                       
                    } else {
                        return redirect('agent/createwidthdraw')->with('error','Not enough amount');
                    
                    }
                } else {

                    return redirect('agent/createwidthdraw')->with('error',"To withdraw money, you must withdraw at least ($agentWidthdraw_minimum_amount->value) kyats.");
                    
                }
            } else {
                return redirect('agent/createwidthdraw')->with('error','user not found');
            }
        }
    
    public function agentwidthdraw_history(Request $request)
        {
            $auth_id = Auth::guard('agent')->user()->id;
            $agent = Agent::find($auth_id);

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
    
            $agentwidthdraws = AgentWidthdraw::where('agent_id',$auth_id)->orderBy('created_at', 'desc')->whereBetween('created_at', [$start, $end])->get();
           
    
    
            
    
            return view('agent.referaluser.agentwidthdraw', compact('agentwidthdraws'));
          
        }
    
        
        public function agentWidthdrawAmount()
        {
            $cash_out_amount = Setting::where('key', 'cash_out_amount')->first();
            if (!empty($cash_out_amount->value)) {
                $data = explode(",", $cash_out_amount->value);
                return response()->json(['data' => $data], 200);
            }
    
            return response()->json([
                'data' => []
            ], 200);
        }
    
}
