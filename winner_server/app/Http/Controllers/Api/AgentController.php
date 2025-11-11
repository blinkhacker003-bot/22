<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PyaeSoneAung\MyanmarPhoneValidationRules\MyanmarPhone;
use App\Helper\checkPhone;
use App\Invoker\invokeAll;
use App\Models\User;
use App\Models\UserReferHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    public function login(Request $request)
    {
        $phone = Agent::where('phone', $request->phone)->first();

        if ($phone) {
            if ($phone->block == 0) {
                if (Auth::guard("agent")->attempt(['phone' => $request->phone, 'password' => $request->password])) {
                    $agent_id = Auth::guard("agent")->user()->id;
                    $agent = Agent::findOrFail($agent_id);

                    // Previous token delete
                    DB::table('oauth_access_tokens')
                        ->where('name', 'agent_auth_token')
                        ->where('user_id', $agent_id)->delete();

                    $create_token = $agent->createToken('agent_auth_token', ["agent"]);
                    $token =  $create_token->accessToken;
                    $token_id =  $create_token->token->id;

                    return response()->json([
                        'result' => 1,
                        'status' => 200,
                        'message' => 'success',
                        'data' => $agent,
                        'token' => $token,
                        'token_id' => $token_id
                    ]);
                } else {
                    return response()->json([
                        'result' => 0,
                        'status' => 401,
                        'message' => 'Password is incorrect!'
                    ], 401);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Block User!'
                ], 403);
            }
        } else {
            return response()->json([
                'result' => 0,
                'status' => 401,
                'message' => 'This number not register'
            ], 401);
        }
    }

    public function create_user(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', new MyanmarPhone]
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success'  => false,
                'message' => 'Wrong phone number'
            ], 400);
        }
        if (checkPhone::number() == 0) {
            $agent = Auth::user();
            //Create New User
            $user = new User();
            $user->agent_id = $agent->id;
            $user->name = $request->name;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->save();
            //Update Agent Ref Count
            $update_agent = Agent::find($agent->id);
            $update_agent->refer_count += 1;
            $update_agent->update();

            $user_info = User::findOrFail($user->id);
            //alert noti for all admin
            $body = 'Agent Created New User';
            invokeAll::adminAlertNoti($body);

            return response()->json([
                'status' => 200,
                'user_info' => $user_info,
                'message' => 'Created user successfully'
            ]);
        } else {
            return response()->json([
                'result' => 0,
                'status' => 400,
                'message' => 'Phone number already exit!'
            ], 400);
        }
    }

    public function agent_users()
    {
        $users = User::orderBy("id", "Desc")->where("agent_id", Auth::user()->id)->get();
        return response()->json([
            'result' =>  $users,
            'status' => 200,
            'message' => 'Agent users: ' . count($users)
        ], 400);
    }

    public function my_referral_his(Request $request)
    {
        if ($request->start_date) {
            $start = $request->start_date;
        } else {
            $start = Carbon::now();
            $start = $start->format('Y-m-d');
        }

        if ($request->end_date) {
            $end = $request->end_date;
        } else {
            $end = Carbon::now();
            $end = $end->format('Y-m-d');
        }

        if ($request->type) {
            $type = $request->type;
        } else {
            $type = '2D';
        }

        $id = Auth::user()->id;
        $get = UserReferHistory::with(['ref_user'])
            ->where('referral_id', $id) // agent_id
            ->where('type', $type)
            ->whereBetween('created_at', [$start . " 00:00:00", $end . " 23:59:59"])
            ->get(['amount', 'section', 'bet_date_3d', 'referral_id', 'user_id', 'created_at']);

        $total_amount = UserReferHistory::with(['ref_user'])
            ->where('referral_id', $id) // agent_id
            ->where('type', $type)
            ->whereBetween('created_at', [$start . " 00:00:00", $end . " 23:59:59"])
            ->sum('amount');

        return response()->json([
            'total_amount' => number_format((float)$total_amount, 2, '.', ''),
            'data' => $get,
        ]);
    }
}
