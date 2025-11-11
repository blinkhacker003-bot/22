<?php

namespace App\Http\Controllers\Agent;

use App\Models\Agent;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class HomeController extends Controller
{
   

    public function dashboard(){
        $auth_id = Auth::guard('agent')->user()->id;
        $agent = Agent::find($auth_id);
       
        return view('agent.dashboard.index',compact('agent'));
    }


    public function create_account()
    {
        return view('user.create_account');
    }

    public function view_account()
    {
        $auth_id = Auth::guard('user')->user()->id;
        $users = User::where('user_id',$auth_id)->get();
        return view('user.view_account',compact('users'));
    }

    public function save_token(Request $request)
    {
        $auth_id = Auth::guard('user')->user()->id;
        $token = User::find($auth_id);
        $token->device_token = $request->token;
        $token->update();

        return[
            'message'=>'success',
        ];
    }
}
