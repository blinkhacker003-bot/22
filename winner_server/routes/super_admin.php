<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\GameController;
use App\Http\Controllers\SuperAdmin\LiveController;
use App\Http\Controllers\SuperAdmin\CashInController;
use App\Http\Controllers\SuperAdmin\CashOutController;
use App\Http\Controllers\SuperAdmin\AgentController;
use App\Http\Controllers\SuperAdmin\MemberInfoController;
use App\Http\Controllers\SuperAdmin\PaymentMethodController;
use App\Http\Controllers\SuperAdmin\SettingController;
use App\Http\Controllers\SuperAdmin\AgentWidthdrawController;
use App\Http\Controllers\SuperAdmin\DashboardCrypto2dController;

/*
|--------------------------------------------------------------------------
| SuperAdmin Routes
|--------------------------------------------------------------------------
*/
// Super Admin
Route::group(['middleware' => ['super_admin'], 'namespace' => 'SuperAdmin', 'prefix' => 'super_admin'], function () {
    // Super Admin Only 
    Route::group(['middleware' => ['super_admin_role']], function () {
        Route::resource('admin', 'AdminController');
        Route::resource('agent', 'AgentController');
        Route::get('/agent-cash-out/{id}', [AgentController::class, 'agentcashout']);
        Route::resource('over_all_setting', 'OverAllSettingController');
    });
    // Super Admin & Admin
    Route::group(['middleware' => ['super_admin_or_admin_role']], function () {
        // Payment 
        Route::resource('payment_method', 'PaymentMethodController');
        Route::post('payment_method/update_cashin_status', 'PaymentMethodController@updateCashinStatus');
        Route::post('payment_method/update_cashout_status', 'PaymentMethodController@updateCashoutStatus');
        Route::post('payment_method/update_status', [PaymentMethodController::class, 'updateStatus']);
        Route::get('/payment-account-delete/{id}', [PaymentMethodController::class, 'paymentAccountDelete'])->name('paymentaccount.delete');
        //2D Section
        Route::resource('section', 'SectionController');
        Route::post('open_or_not_section', 'SectionController@openOrNotSection2D');
        //3D Section
        Route::get('section_3d/create', 'SectionController@create_3d');
        Route::post('section_3d/store', 'SectionController@store_3d');
        Route::get('section_3d/{id}/edit', 'SectionController@edit_3d');
        Route::post('section_3d/update/{id}', 'SectionController@update_3d');
        Route::post('section_3d/{id}/destroy', 'SectionController@destroy_3d');
        // Crypto 2D Section
        Route::get('section_c2d/{time_section}/edit', 'SectionCrypto2dController@edit');
        Route::put('section_c2d/{time_section}', 'SectionCrypto2dController@update')->name('section_crypto_2d.update');
        //hot block
        Route::get('hotblock', 'HotBlockController@index');
        Route::post('hotblock/{id}', 'HotBlockController@hotblock');
        Route::post('hotblock3d/{id}', 'HotBlockController@hotblock3d');
        // hot block cyrpto 2D
        Route::get('hotblock_c2d', 'HotBlockController@index_c2d');
        Route::post('hotblock_c2d/{hotblock}', 'HotBlockController@hotblock_c2d');
        //hot block 3d
        Route::get('hotblock_3d', 'HotBlockController@index_3d');
        Route::post('hot_3d/create', 'HotBlockController@create_hot_3d');
        Route::post('block_3d/create', 'HotBlockController@create_block_3d');
        Route::post('hot_3d/edit/{id}', 'HotBlockController@edit_hot_3d');
        Route::post('block_3d/edit/{id}', 'HotBlockController@edit_block_3d');
        Route::post('hotblock_3d/delete/{id}', 'HotBlockController@delete_hot_block');
        // 2D lucky_number
        Route::resource('lucky_number', 'LuckyNumberController');
        Route::post('lucky_number/approve/{id}', 'LuckyNumberController@approve');
        // 3D lucky_number
        Route::get('lucky_number_3d', 'LuckyNumberController@index_3d');
        Route::post('lucky_number/approve_3d/{id}', 'LuckyNumberController@approve_3d');
        // Crypto 2D lucky_number
        Route::get('lucky_number_c2d', 'LuckyNumberController@index_c2d');
        Route::get('lucky_number_c2d/create', 'LuckyNumberController@create_c2d');
        Route::post('lucky_number_c2d/approve/{lucky_number}', 'LuckyNumberController@approve_c2d');
        // Setting
        Route::get('/settings', [SettingController::class, 'index']);
        Route::post('/cashin-mini/{key}', [SettingController::class, 'cashInMinimumAmount'])->name('cashin.mini');
        Route::post('/cashout-mini/{key}', [SettingController::class, 'cashOutMinimumAmount'])->name('cashout.mini');
        Route::post('/cashin-amount/{key}', [SettingController::class, 'cashInAmount'])->name('cashin.amount');
        Route::post('/cashout-amount/{key}', [SettingController::class, 'cashOutAmount'])->name('cashout.amount');
        Route::put('/app-update/{id}', [SettingController::class, 'appForceUpdate'])->name('app.update');
        Route::post('/toggle_game_maintenance', [SettingController::class, 'toggleGameMainTenance']);
    });
    // Super Admin & Admin & Staff
    Route::get('dashboard', 'DashboardController@dashboard')->middleware('activity_check');
    Route::get('dashboard_3d', 'Dashboard3dController@dashboard_3d')->middleware('activity_check');
    Route::get('dashboard_c2d', 'DashboardCrypto2dController@dashboard');
    Route::resource('user', 'UserController');
    Route::get('userlvltwo', 'UserController@userlvltwo');
    Route::post('user/user_lvl_2/approve/{id}', 'UserController@user_lvl_2_approve');
    Route::post('user/user_lvl_2/reject/{id}', 'UserController@user_lvl_2_reject');
    Route::resource('profile', 'ProfileController')->middleware('profile_check');
    Route::resource('category', 'CategoriesController');
    Route::resource('service', 'ServiceController');
    Route::resource('lottery_off_day', 'LotteryOffDayController');
    Route::resource('blog', 'BlogController');
    Route::resource('city', 'CityController');
    Route::resource('header_play_text', 'HeaderPLayTextController');
    Route::resource('banner', 'BannerController');
    Route::resource('noti', 'NotiController');
    Route::get('update_noti/{id}', 'NotiController@updateNoti');
    //notification
    Route::get('/notification', 'NotiController@getAllNotiCount');
    // credit in
    Route::get('credit_history', 'CreditController@credit_history');
    Route::get('credit_all_agent', 'CreditController@credit_all_agent');
   
    // commission
    Route::get('commission_history', 'CommissionHistroyController@commission_history');
    Route::get('user_refer_history', 'CommissionHistroyController@user_refer_history');
    //user block
    Route::post('user/add_block', 'BlockController@user_add_block');

    //2D Bet Slip
    Route::get('bet_slip', 'BetSlipController@bet_slip');
    Route::get('bet_slip/{id}', 'BetSlipController@bet_slip_detail');
    Route::post('bet_slip/pay_reward/{id}/{amount}', 'BetSlipController@pay_reward');

    //3D Bet Slip
    Route::get('bet_slip_3d', 'BetSlip3dController@bet_slip_3d');
    Route::get('bet_slip_3d/{id}', 'BetSlip3dController@bet_slip_detail');

    // Crypto 2D Bet Slip
    Route::get('bet_slip_c2d', 'BetSlipCrypto2dController@bet_slip_crypto_2d');
    Route::get('bet_slip_c2d/{id}', 'BetSlipCrypto2dController@bet_slip_crypto_2d_detail');

    //Cash in Cash out
    Route::get('cash_in/{id}', 'CashInController@cash_in');
    Route::post('cash_in_create/{id}', 'CashInController@cash_in_create');
    Route::get('cash_in_history/{id}', 'CashInController@cash_in_history');

    Route::get('cash_out/{id}', 'CashOutController@cash_out');
    Route::post('cash_out_create/{id}', 'CashOutController@cash_out_create');
    Route::get('cash_out_history/{id}', 'CashOutController@cash_out_history');


    //live
    Route::get('times', [LiveController::class, 'times']);
    Route::post('custom/{id}', [LiveController::class, 'custom']);
    Route::post('custom_c2d/{custom_record}', [LiveController::class, 'custom_c2d']);

    //Dashboard
    Route::post('grant_numbers', 'BetSlipController@all_bets');
    Route::post('daily_grant_numbers', 'BetSlipController@daily_all_bets');
    Route::post('time_statics', 'DashboardController@time_statics');
    Route::post('daily_statics', 'DashboardController@daily_statics');
    Route::post('single_detail', 'BetSlipController@single_bet_detail');
    Route::post('daily_detail', 'BetSlipController@daily_bet_detail');

    Route::post('clearance', 'DashboardController@clearance');
    Route::post('check_password', 'DashboardController@check_password');
    Route::post('bet_slips', 'DashboardController@bet_slips');
    Route::post('daily_bet_slips', 'DashboardController@daily_bet_slips');
    Route::post('check_ref_password', 'DashboardController@check_ref_password');

    //Dashboard Crypto 2D
    Route::post('grant_numbers_c2d', 'BetSlipCrypto2dController@all_bets');
    Route::post('clearance_c2d', 'DashboardCrypto2dController@clearance');
    Route::post('clearance_c2d_money', 'DashboardCrypto2dController@clearance_money');
    Route::post('refund_money', 'DashboardCrypto2dController@refund_money');
    Route::post('time_statics_c2d', 'DashboardCrypto2dController@time_statics');
    Route::post('daily_grant_numbers_c2d', 'BetSlipCrypto2dController@daily_all_bets');
    Route::post('daily_statics_c2d', 'DashboardCrypto2dController@daily_statics');
    Route::post('single_detail_c2d', 'BetSlipCrypto2dController@single_bet_detail');
    Route::post('daily_detail_c2d', 'BetSlipCrypto2dController@daily_bet_detail');

    Route::post('bet_slips_c2d', 'DashboardCrypto2dController@bet_slips');
    Route::post('daily_bet_slips_c2d', 'DashboardCrypto2dController@daily_bet_slips');

    //Dashboard 3D
    Route::post('grant_numbers_3d', 'Dashboard3dController@grant_numbers_3d');
    Route::post('time_statics_3d', 'Dashboard3dController@time_statics_3d');
    Route::post('single_detail_3d', 'Dashboard3dController@single_detail_3d');
    Route::post('hot_block_3d', 'Dashboard3dController@hot_block_3d');
    Route::post('clearance_3d', 'Dashboard3dController@clearance_3d');
    Route::post('clearance_status_3d', 'Dashboard3dController@clearance_status_3d');
    Route::post('refund_3d', 'Dashboard3dController@refund_3d');

    // Report
    Route::get('report_2d', 'ReportController@report_2d');
    Route::get('report_3d', 'ReportController@report_3d');
    Route::get('report_c2d', 'ReportController@report_crypto_2d');
    Route::post('daily_static', 'ReportController@daily_static');
    Route::get('report_user', 'ReportController@report_user');

    //activity log
    Route::get('activity_log', 'ActivityLogController@index');

    // CashIn
    Route::get('/cash-in', [CashInController::class, 'index']);
    Route::post('/cashin_confirm/{id}', [CashInController::class, 'cashinConfirm'])->name('cashin.confirm');
    Route::post('/cashin_reject/{id}', [CashInController::class, 'cashinReject'])->name('cashin.reject');

    // CashOut
    Route::get('/cash-out', [CashOutController::class, 'index']);
    Route::post('/cashout_confirm/{id}', [CashOutController::class, 'cashoutConfirm'])->name('cashout.confirm');
    Route::post('/cashout_reject/{id}', [CashOutController::class, 'cashoutReject'])->name('cashout.reject');


    //agent widthdraw
     Route::get('/agentwidthdraw', [AgentWidthdrawController::class, 'index']);
     Route::post('/agentwidthdraw_confirm/{id}', [AgentWidthdrawController::class, 'agentwidthdrawConfirm'])->name('agentwidthdraw.confirm');
     Route::post('/agentwidthdraw_reject/{id}', [AgentWidthdrawController::class, 'agentwidthdrawReject'])->name('agentwidthdraw.reject');

   

    //Promo cash in
    Route::get('promo_cash_in', 'PromoCashInController@index');
    Route::post('create_cash_in_promo', 'PromoCashInController@create');
    Route::post('update_cash_in_promo/{id}', 'PromoCashInController@update');
    Route::post('delete_cash_in_promo/{id}', 'PromoCashInController@delete');
    Route::post('status_cash_in_promo', 'PromoCashInController@status');

    //social link
    Route::get('social_link', 'SocialLinkController@index');
    Route::post('social_link_update', 'SocialLinkController@update');
    Route::get('social_link/qr_image_delete', 'SocialLinkController@qr_image_delete');

        //winner history
   Route::get('winner_history', 'WinnerHistoryController@index');
});
