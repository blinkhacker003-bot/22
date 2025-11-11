<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\User;
use App\Models\UserReferHistory;
use App\Http\Requests\UserCreateRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\Notification;
use App\Helper\checkPhone;
use Illuminate\Support\Facades\Auth;
use App\Invoker\invokeAll;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class AgentUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $auth_id = Auth::guard('agent')->user()->id;
        $agent = Agent::find($auth_id);
        // $query = User::where('agent_id',$auth_id)->get();
        // return $query;
        if ($request->ajax()) {
       
            $query = User::where('agent_id',$auth_id)->get();
          
            $table = Datatables::of($query);
           
            $table->addColumn('placeholder', '&nbsp;');
            $table->editColumn('image', function ($row) {
                if ($row->image) {
                    return sprintf(
                        "<img src='{{ asset($row->image) }}' width='50' class='mt-1'>"
                    );
                }

                return '';
            });

            $table->editColumn('id', function ($row) {
                return $row->id ? $row->id : "-";
            });
            $table->editColumn('name', function ($row) {
                return $row->name ? $row->name : "-";
            });
            $table->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at : "-";
            });
           
            $table->editColumn('phone', function ($row) {
                return $row->phone ? $row->phone : "-";
            });
            $table->editColumn('balance', function ($row) {
                return $row->balance ? $row->balance : "-";
            });
            
           
            $table->editColumn('lvl_2', function ($row) {
                if ($row->lvl_2 == 1) {
                    return sprintf(
                        "<small class='badge badge-info'>lvl 2</small>"
                    );
                }

                return sprintf(
                    "<small class='badge badge-info'>lvl 1</small>"
                );
            });


            $table->rawColumns([ 'placeholder', 'block', 'lvl_2']);

            return $table->make(true);
        }
     
       
        return view('agent.referaluser.index',compact('agent'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $auth_id = Auth::guard('agent')->user()->id;
        $agent = Agent::find($auth_id);
        return view('agent.referaluser.create',compact('agent'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserCreateRequest $request)
    {
       
        if (checkPhone::number() == 0) {
            $agent = Auth::guard('agent')->user()->id;

            $image = $request->file('image');
            $user = new User();
            $user->agent_id = $agent;
            $user->name = $request->name;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);

            if ($request->hasFile('image')) {
                $user->image = $image->store('user');
            }
            $user->save();
         

            $user_info = User::findOrFail($user->id);
            //alert noti for all admin
            if ($request->referral) {
                //Update Agent Ref Count
                $update_agent = Agent::find($referral_id);
                $update_agent->refer_count += 1;
                $update_agent->update();
                $body = 'New User Registered By Using Referral Of' . $update_agent->name;
            } else {
                $body = 'New User Registered';
            }
            invokeAll::adminAlertNoti($body);

           
            return redirect('agent/refrealuser')->with('flash_message', 'User Created');
        } else {
            return redirect('agent/user/create')->with('error_message', 'Phone Number Exit!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function referhistory(Request $request)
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

        $referral_histories = UserReferHistory::where('referral_id',$auth_id)->orderBy('created_at', 'desc')->whereBetween('created_at', [$start, $end])->get();
       


        

        return view('agent.referaluser.referhistory', compact('referral_histories'));

    }
}
