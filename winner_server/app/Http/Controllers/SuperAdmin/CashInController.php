<?php

namespace App\Http\Controllers\SuperAdmin;

use Carbon\Carbon;
use App\Models\User;
use App\Helper\helper;
use App\Models\CashIn;
use App\Invoker\invokeAll;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\CashInRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CashInController extends Controller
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

        $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->get();
        foreach($cash_ins as $cash_in){
            $cash_in->read = 1;
            $cash_in->save();
        }

        if($request->status){
            $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('status', $request->status)->get();
        }

        if($request->promo){
            $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->whereNotNull('promo_id')->get();
        }

        if($request->payment){
            $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('payment_id', $request->payment)->get();
        }

        if($request->status && $request->promo){
            $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('status', $request->status)->whereNotNull('promo_id')->get();
        }

        if($request->status && $request->payment){
            $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('status', $request->status)->where('payment_id', $request->payment)->get();
        }

        if($request->promo && $request->payment){
            $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->whereNotNull('promo_id')->where('payment_id', $request->payment)->get();
        }

        if($request->status && $request->promo && $request->payment){
            $cash_ins = CashIn::orderBy('created_at', 'desc')->whereBetween('date', [$start, $end])->where('status', $request->status)->whereNotNull('promo_id')->where('payment_id', $request->payment)->get();
        }

        $payments = CashIn::select(DB::raw('count(*) as user_count, payment_id'))->groupBy('payment_id')->get();
        

        return view('super_admin.cash_in.index', compact('cash_ins', 'payments'));
    }

    public function cashinConfirm(Request $request, $id)
    {
        if (!empty($request->cashin_password)) {
            $admin = Auth::guard('super_admin')->user();

            if (Hash::check($request->cashin_password, $admin->password)) {
                $user = User::findOrFail($request->user_id);

                $cash_in = CashIn::findOrFail($id);
                $cash_in->status = "Approve";
                $cash_in->old_amount = $user->balance;
                $cash_in->update();

                if($cash_in->promo_id){
                    invokeAll::promoTurnover($cash_in);
                }else{
                    $user->balance = $user->balance + $request->amount;
                    $user->update();
                }
                //alert noti for user
                $title = 'Cash In Approve';
                invokeAll::userAlertNoti($title, number_format($request->amount).'MMK approved by admin.', $user->id);

                return redirect()->back()->with('flash_message', 'Approve');
            }else{
                return redirect()->back()->with('error_message', 'Incorrect your password');
            }
        }else{
            return redirect()->back()->with('error_message', 'Please enter your password');
        }
    }

    public function cashinReject(Request $request, $id)
    {
        if (!empty($request->reject_password)) {
            $admin = Auth::guard('super_admin')->user();

            if (Hash::check($request->reject_password, $admin->password)) {
                $cash_in = CashIn::findOrFail($id);
                $cash_in->status = "Reject";
                $cash_in->message = $request->message;
                $cash_in->update();

                //alert noti for user
                $title = 'Cash In Reject';
                invokeAll::userAlertNoti($title, $request->message, $cash_in->user_id);

                return redirect()->back()->with('flash_message', 'Reject');
            } else {
                return redirect()->back()->with('error_message', 'Incorrect your password');
            }
        } else {
            return redirect()->back()->with('error_message', 'Please enter your password');
        }

    }

    public function cash_in($id)
    {
        $user = User::findOrFail($id);
        $payments = PaymentMethod::where('status',0)->get();
        return view('super_admin.cash_in.cash_in_create',compact('user','payments'));
    }

    public function cash_in_create($id, CashInRequest $request)
    {
        $user = User::findOrFail($id);
        $balance = $user->balance;
        $user->balance = $balance + $request->amount;
        $user->update();

        $super_admin_id = Auth::guard('super_admin')->user()->id;
        $datetime = helper::currentDateTime();
        $cash_in = new CashIn();
        $cash_in->user_id = $id;
        $cash_in->payment_id = $request->payment_id;
        $cash_in->amount = $request->amount;
        $cash_in->account_name = $user->name;
        $cash_in->user_phone = $user->phone;
        $cash_in->status = "Approve";
        $cash_in->old_amount = $balance;
        $cash_in->super_admin_id = $super_admin_id;
        $cash_in->date = $datetime['date'];
        $cash_in->time = $datetime['time'];
        $cash_in->save();
        return redirect('super_admin/user')->with('flash_message','Success Cash In');
    }

    public function cash_in_history($id)
    {
        $cash_ins = CashIn::where('user_id',$id)->orderBy('created_at', 'desc')->get();
        return view('super_admin.cash_in.cash_in_history',compact('cash_ins'));
    }

}
