<?php

namespace App\Http\Controllers\SuperAdmin;

use Carbon\Carbon;
use App\Models\User;
use App\Helper\helper;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\SectionCrypto2d;
use App\Models\UserBet;
use App\Models\UserBet3d;
use App\Models\UserBetCrypto2d;

class WinnerHistoryController extends Controller
{
    public function index(Request $request)

    {

        $type=$request->type;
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
      
       if($type == '' || $type == '2D'){
        $winners = UserBet::where("win", 1)->whereBetween('date', [$start, $end])->where("reward", 1)->where("reward_amount", ">", 0)->orderBy("date", "Desc")->get();
       }
       if($type == '3D'){
        $winners = UserBet3d::where("win", 1)->whereBetween('date', [$start, $end])->where("reward", 1)->where("reward_amount", ">", 0)->orderBy("date", "Desc")->get();
       }
       if($type == 'C2D'){
        $winners = UserBetCrypto2d::where("win", 1)->whereBetween('date', [$start, $end])->where("reward", 1)->where("reward_amount", ">", 0)->orderBy("date", "Desc")->get();
       }
            
        
            
    
        
        return view('super_admin.winner_history.index', compact('type','winners'));
    }
}