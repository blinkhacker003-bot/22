<?php

namespace App\Providers;

use App\Models\Agent;
use App\Models\CashIn;
use App\Models\CashOut;
use App\Models\UserBet;
use App\Models\MasterAgent;
use App\Models\SuperAdminNoti;
use App\Models\SeniorAgentNoti;
use App\Models\User;
use App\Models\AgentWidthdraw;
use App\Models\UserBet3d;
use App\Models\UserBetCrypto2d;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //Notification
        View::composer('*', function($view)
        {
            if(Auth::guard('super_admin')->check()){
                $auth_id = Auth::guard('super_admin')->user()->id;

                $today = date('Y-m-d');
                // BetSlips
                $bet_slip_count = UserBet::where('read',0)->where('date',$today)->get();
                $bet_slip_3d_count = UserBet3d::where('read',0)->where('date',$today)->get();
                $bet_slip_c2d_count= UserBetCrypto2d::where('read',0)->where('date',$today)->get();
                // CashIn or Out
                $cash_in_count = CashIn::where('read', 0)->where('date',$today)->get();
                $cash_out_count = CashOut::where('read', 0)->where('date',$today)->get();
                $agent_widthdraw_count = AgentWidthdraw::where('read', 0)->where('date',$today)->get();
                // User
                $user_count =  User::where('read', 0)->get();
                $view->with('bet_slip_count', $bet_slip_count)
                     ->with('bet_slip_3d_count', $bet_slip_3d_count)
                     ->with('bet_slip_c2d_count', $bet_slip_c2d_count)
                     ->with('cash_in_count', $cash_in_count)
                     ->with('cash_out_count', $cash_out_count)
                     ->with('agent_widthdraw_count', $agent_widthdraw_count)
                     ->with('user_count', $user_count);
            }

            if(Auth::guard('senior_agent')->check()){
                $auth_id = Auth::guard('senior_agent')->user()->id;
                $master_agent_id = MasterAgent::where('senior_agent_id',$auth_id)->select('id')->get();
                $agent_id = Agent::where('senior_agent_id',$auth_id)->select('id')->get();


                $today = date('Y-m-d');
                $bet_slip_count = UserBet::where('read',0)->whereHas('user',  function ($q) use ($auth_id,$master_agent_id,$agent_id) {
                                  $q->where('senior_agent_id', $auth_id)
                                  ->orWhereIn('master_agent_id',$master_agent_id)
                                  ->orWhereIn('agent_id',$agent_id);
                                  })->where('date',$today)->get();

                $view->with('bet_slip_count', $bet_slip_count);
            }

            if(Auth::guard('master_agent')->check()){
                $auth_id = Auth::guard('master_agent')->user()->id;
                $agent_id = Agent::where('master_agent_id',$auth_id)->select('id')->get();

                $today = date('Y-m-d');
                $bet_slip_count = UserBet::where('read',0)->whereHas('user',  function ($q) use ($auth_id,$agent_id) {
                                  $q->where('master_agent_id', $auth_id)
                                  ->orWhereIn('agent_id',$agent_id);
                                  })->where('date',$today)->get();
                $view->with('bet_slip_count', $bet_slip_count);
            }

            if(Auth::guard('agent')->check()){
                $auth_id = Auth::guard('agent')->user()->id;
                $today = date('Y-m-d');
                $bet_slip_count = UserBet::where('read',0)->whereHas('user',  function ($q) use ($auth_id) {
                    $q->where('agent_id', $auth_id);
                    })->where('date',$today)->get();
                $view->with('bet_slip_count', $bet_slip_count);
            }

        });
    }
}
