<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\User;
use App\Models\Agent;
use App\Helper\helper;
use App\Models\CashIn;
use App\Helper\checkPhone;
use App\Models\SuperAdmin;
use App\Models\MasterAgent;
use App\Models\SeniorAgent;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UserCreateRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Invoker\invokeAll;
use App\Models\UserLevel2;
use CasinoGames\Facade\CasinoGames;
use phpseclib3\Crypt\RC2;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
       
            $query = User::query();
            $table = Datatables::of($query);
            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('block', 'block');
            $table->addColumn('actions', 'actions');
            $table->editColumn('block', function ($row) {
                return view('super_admin.user.block', compact(
                    'row'
                ));
            });

            $table->editColumn('actions', function ($row) {

                return view('super_admin.user.action', compact(
                    'row'
                ));
            });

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
            $table->editColumn('agent_name', function ($row) {
                if (isset($row->agent->name)) {
                    return $row->agent->name;
                  }else{
                    return  "-";
                  }
               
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


            $table->rawColumns(['actions', 'placeholder', 'block', 'lvl_2']);

            return $table->make(true);
        }
        // Read
        DB::table('users')->where('read', '=', 0)->update(array('read' => 1));
        return view('super_admin.user.index');
    }

  

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $payment_methods = PaymentMethod::where('status', 0)->get();
        return view('super_admin.user.create', compact('payment_methods'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserCreateRequest $request)
    {
        if ($request->balance) {
            $request->validate([
                'balance' => 'numeric',
            ]);
        }
        //$user_code = substr(md5($request->phone), 0, 10);
        // $referral = invokeAll::generateReferralCode();
        if (checkPhone::number() == 0) {
            $super_admin_id = Auth::guard('super_admin')->user()->id;

            $image = $request->file('image');
            $user = new User();
            $user->super_admin_id = $super_admin_id;
            $user->name = $request->name;
            //$user->user_code = $user_code;
            // $user->referral = $referral;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->balance = $request->balance;
            if ($request->hasFile('image')) {
                $user->image = $image->store('user');
            }
            $user->save();

            if ($request->balance) {
                $datetime = helper::currentDateTime();
                $cash_in = new CashIn();
                $cash_in->user_id = $user->id;
                $cash_in->payment_id = $request->payment_id;
                $cash_in->amount = $request->balance;
                $cash_in->super_admin_id = $super_admin_id;
                $cash_in->status = 'Approve';
                $cash_in->date = $datetime['date'];
                $cash_in->time = $datetime['time'];
                $cash_in->save();
            }     
            return redirect('super_admin/user')->with('flash_message', 'User Created');
        } else {
            return redirect('super_admin/user/create')->with('error_message', 'Phone Number Exit!');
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
        $user = User::findOrFail($id);
      
        return view('super_admin.user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('super_admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, $id)
    {
        if ($request->balance) {
            $request->validate([
                'balance' => 'numeric',
            ]);
        }
        if ($request->phone) {
            if (checkPhone::number() == 0) {
                $old_password = User::findOrFail($id)->password;
                $request->password = $request->password ? Hash::make($request->password) : $old_password;

                $user = User::findOrFail($id);
                $user->name = $request->name;
                $user->phone = $request->phone;
                $user->password = $request->password;

                if ($request->hasFile('image')) {
                    Storage::delete($user->image);
                    $user->image =  $request->file('image') ? $request->file('image')->store('user') : $user->image;
                }
                $user->update();

                return redirect('super_admin/user')->with('flash_message', 'User updated!');
            } else {
                return redirect("super_admin/user/$id/edit")->with('error_message', 'Phone Number Exit!');
            }
        } else {
            $old_password = User::findOrFail($id)->password;
            $request->password = $request->password ? Hash::make($request->password) : $old_password;

            $user = User::findOrFail($id);
            $user->name = $request->name;
            $user->password = $request->password;

            if ($request->hasFile('image')) {
                Storage::delete($user->image);
                $user->image =  $request->file('image') ? $request->file('image')->store('user') : $user->image;
            }
            $user->update();

            return redirect('super_admin/user')->with('flash_message', 'User updated!');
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
        $user = User::findOrFail($id);
        $user->delete = 1;
        $user->phone = $user->phone . '-delete' . $id;
        $user->update();
        return redirect('super_admin/user')->with('flash_message', 'User deleted!');
    }

    public function user_lvl_2_approve($id)
    {
        $approve = UserLevel2::findOrfail($id);
        $approve->status = 'approve';
        $approve->update();

        $user = User::find($approve->user_id);
        $user->lvl_2 = 1;
        $user->update();

        return redirect('super_admin/user')->with('flash_message', 'User Level 2 Approved');
    }

    public function user_lvl_2_reject($id)
    {
        $reject = UserLevel2::findOrfail($id);
        $reject->status = 'reject';
        $reject->update();
        return redirect('super_admin/user')->with('flash_message', 'User Level 2 Reject');
    }
}
