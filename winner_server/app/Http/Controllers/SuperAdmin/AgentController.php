<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Helper\checkPhone;
use App\Models\Agent;
use App\Models\City;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\AgentCreateRequest;
use App\Http\Requests\AgentUpdateRequest;
use App\Invoker\invokeAll;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agents = Agent::all();
        return view ('super_admin.agent.index',compact('agents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $citites = City::all();
        return view ('super_admin.agent.create',compact('citites'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AgentCreateRequest $request)
    {
       
        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $referral = invokeAll::generateReferralCode();
      
        if(checkPhone::number() == 0){
            if($request->hasFile('image')) {
                $image = $request->file('image');
                $Agent = new Agent();
                $Agent->super_admin_id = $super_admin_id;
                $Agent->name = $request->name;
                $Agent->phone = $request->phone;
                $Agent->password = Hash::make($request->password);
                $Agent->image = $image->store('agent');
                $Agent->phone = $request->phone;
                $Agent->twodpercent = $request->twodpercent;
                $Agent->referral = $referral;
                $Agent->threedpercent = $request->threedpercent;
                $Agent->cryptonpercent = $request->cryptonpercent;
                $Agent->city_id = $request->city_id;
                $Agent->save();
            }else{
                $agent = new Agent();
                $agent->super_admin_id = $super_admin_id;
                $agent->name = $request->name;
                $agent->phone = $request->phone;
                $agent->password = Hash::make($request->password);
                $agent->twodpercent = $request->twodpercent;
                $agent->referral = $referral;
                $agent->threedpercent = $request->threedpercent;
                $agent->cryptonpercent = $request->cryptonpercent;
                $agent->city_id = $request->city_id;
                $agent->save();
            }
            return redirect('super_admin/agent')->with('flash_message',' Agent Created');
        }else{
            return redirect("super_admin/agent/create")->with('error_message','Phone Number Exit!');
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
        $agent = Agent::findOrFail($id);
        $cities = City::all();
        return view('super_admin.agent.show',compact('agent','cities'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $agent = Agent::findOrFail($id);
        $cities = City::all();
        return view('super_admin.agent.edit',compact('agent','cities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(AgentUpdateRequest $request, $id)
    {
        if($request->phone){
            if($request->phone){
                $request->validate([
                    'phone' => 'numeric',
                ]);
            }
            if(checkPhone::number() == 0){
                $old_password = Agent::findOrFail($id)->password;
                $request->password = $request->password ? Hash::make($request->password) : $old_password;

                $agent = Agent::findOrFail($id);
                $agent->name = $request->name;
                $agent->phone = $request->phone;
                $agent->password = $request->password;
                $agent->twodpercent = $request->twodpercent;
                $agent->threedpercent = $request->threedpercent;
                $agent->cryptonpercent = $request->cryptonpercent;
                $agent->city_id = $request->city_id;
               

                if($request->hasFile('image')) {
                    Storage::delete($agent->image);
                    $agent->image =  $request->file('image') ? $request->file('image')->store('super_admin') : $agent->image;
                }
                $agent->update();
                return redirect('super_admin/agent')->with('flash_message', 'Admin updated!');
            }else{
                return redirect("super_admin/agent/$id/edit")->with('error_message','Phone Number Exit!');
            }
        }else{
            $old_password = Agent::findOrFail($id)->password;
            $request->password = $request->password ? Hash::make($request->password) : $old_password;

            $agent = Agent::findOrFail($id);
            $agent->name = $request->name;
            $agent->password = $request->password;
            $agent->twodpercent = $request->twodpercent;
            $agent->threedpercent = $request->threedpercent;
            $agent->cryptonpercent = $request->cryptonpercent;
            $agent->city_id = $request->city_id;

            if($request->hasFile('image')) {
                Storage::delete($agent->image);
                $agent->image =  $request->file('image') ? $request->file('image')->store('super_admin') : $agent->image;
            }
            $agent->update();
            return redirect('super_admin/agent')->with('flash_message', 'Admin updated!');
        }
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
    public function agentcashout($id)
    {
        $agent = Agent::findOrFail($id);
        $cities = City::all();
        return view('super_admin.agent.edit',compact('agent','cities'));
    }
}
