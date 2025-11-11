<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppUpdate;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function appSetting()
    {
        $app_setting = AppUpdate::first();
        return response()->json([
            'data' => $app_setting
        ]);
    }
    public function HideWalletVersion()
    {
        $app_setting = AppUpdate::first();
       
        return response()->json([
            'data' => $app_setting->wallet_hide_version
        ]);
    }
}
