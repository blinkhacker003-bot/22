<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Helper\helper;
use App\Models\CashIn;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FirebaseController;
use App\Invoker\invokeAll;
use App\Models\OverAllSetting;
use App\Models\PaymentMethod;
use App\Models\PromoCashIn;
use App\Notifications\TelegramCashInNotification;

class CashInController extends Controller
{
    public function cashin(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required',
            'payment_id' => 'required',
            'amount' => 'required|numeric'
        ]);

        if ($request->is_mobile_topup) {
            $this->validate($request, [
                'voucher_code' => 'required|unique:cash_ins'
            ]);
        } else {
            $this->validate($request, [
                'holder_phone' => 'required',
                'transaction_id' => 'required|min:6|max:200',
            ]);
            // check only one day
            $date =  date('Y-m-d');
            $already_existed = CashIn::where('date', $date)
                ->where('transaction_id', $request->transaction_id)
                ->get();
            if (count($already_existed) > 0) {
                return response()->json([
                    'message' => 'The transaction ID has already been taken.'
                ], 400);
            }
        }

        $user = User::where('id', $request->user_id)->first();
        $cashin_minimum_amount = Setting::where('key', 'cash_in_minimum_amount')->first();

        if ($request->amount >= $cashin_minimum_amount->value ?? 0) {
            $datetime = helper::currentDateTime();
            $cash_in = new CashIn();
            $cash_in->user_id = $request->user_id;
            $cash_in->payment_id = $request->payment_id;
            // If cash in type is mobile_top_up,...
            if ($request->is_mobile_topup) {
                $pay_method = PaymentMethod::where('id', $request->payment_id)->first();
                $cut = ($pay_method->percentage / 100) * $request->amount;
                $cash_in_amount = $request->amount - $cut;
                $cash_in->voucher_code = $request->voucher_code;
            } else {
                $cash_in_amount = $request->amount;
            }
            $cash_in->account_name = $request->account_name ? $request->account_name : $user->name;
            $cash_in->transaction_id = $request->transaction_id;
            $cash_in->user_phone = $request->user_phone ? $request->user_phone : $user->phone;
            $cash_in->amount = $cash_in_amount;
            $cash_in->holder_phone = $request->holder_phone;
            $cash_in->old_amount = $user->balance;
            $cash_in->date = $datetime['date'];
            $cash_in->time = $datetime['time'];
            $cash_in->save();

            //alert noti for all admin
            $body = 'User Cash In';
            invokeAll::adminAlertNoti($body);
            $user->notify(new TelegramCashInNotification($cash_in));
            return response()->json([
                'message' => 'CashIn Request Success'
            ], 200);
        } else {
            return response()->json([
                "message" => "To top up, you must top up at least ($cashin_minimum_amount->value) Kyats"
            ], 400);
        }
    }

    public function cash_in_history(Request $request)
    {
        $user_id = Auth::user()->id;
        $start_date = $request->query('start_date');
        $end_date = $request->query('end_date');

        if ($start_date) {
            $start = $start_date;
        } else {
            $start = Carbon::now();
        }

        if ($end_date) {
            $end = $end_date;
        } else {
            $end = Carbon::now();
        }

        $cash_in_history = CashIn::where('user_id', $user_id)->orderBy('id', 'desc')->whereBetween('date', [$start, $end])->get();

        return response()->json([
            'data' => $cash_in_history
        ], 200);
    }

    public function cashInAmount()
    {
        $cash_in_amount = Setting::where('key', 'cash_in_amount')->first();
        if (!empty($cash_in_amount->value)) {
            $data = explode(",", $cash_in_amount->value);
            return response()->json(['data' => $data], 200);
        }

        return response()->json([
            'data' => []
        ], 200);
    }

    public function check_game_balance()
    {
        $user_id = Auth::user()->id;
        $get_balance = new FirebaseController();
        $user_balance = $get_balance->getValue($user_id);

        if ($user_balance['last_balance'] > 1000) {
            return response()->json([
                'message' => 'Your game balance more than 1000'
            ], 400);
        }

        return response()->json([
            'message' => 'ok'
        ], 200);
    }
}
