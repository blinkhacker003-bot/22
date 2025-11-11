<?php

use App\Events\ClaimBox;
use App\Events\WinMessage;
use App\Events\NumberEvent;
use App\Http\Controllers\Api\CashInController;
use App\Http\Controllers\Api\CashOutController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\PaymentMethodController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\SuperAdmin\LiveController;
use App\Http\Controllers\SuperAdmin\BetSlipController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\PaymentStatementController;
use CasinoGames\Facade\CasinoGames;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// User
Route::group(['namespace' => 'Api',], function () {
    Route::get('section', 'SectionController@index');
    Route::get('section_crypton2d', 'SectionController@section_crypton2d');
    Route::get('section_3d', 'SectionController@section_3d');
    Route::get('web_section', 'SectionController@web');
    Route::get('hot_block', 'SectionController@hot_block');
    Route::get('hot_block_c2d', 'SectionController@hot_block_c2d');
    Route::get('hot_block_mobile', 'SectionController@hot_block_mobile');
    Route::get('blog', 'BlogController@index');
    Route::get('service', 'ServiceController@index');
    Route::post('two_d', 'TwoDController@index');
    Route::post('new_two_d', 'TwoDController@nTwoD');
    Route::post('crypto_two_d', 'TwoDController@cryptoTwoD');
    Route::get('three_d', 'ThreeDController@three_d');
    Route::get('betting_setting', 'BettingSetting@index');
    Route::get('lottery_off_day', 'LotteryOffDayController@index');
    Route::get('category', 'CategoryController@index');
    Route::get('city', 'CityController@index');
    Route::get('header_play_text', 'HeaderPlayTextController@index');
    Route::get('banner', 'BannerController@index');
    Route::get('banner_mobile', 'BannerController@banner_mobile');
    Route::post('get_agent_phone/{id}', 'GetAgentPhoneController@index');
    Route::post('user/get_token', 'UserController@getToken');
    Route::get('luckynumber_daily', 'LuckyNumberController@luckynumber_daily');
    Route::get('luckynumber3d', 'LuckyNumberController@luckynumber3d');
    Route::get('luckynumbercrypton2d', 'LuckyNumberController@luckynumbercrypton2d');
    Route::get('social_link', 'SocialLinkController@index');
    Route::post('user/login', 'UserController@login');
    Route::post('user/send_otp', 'UserController@send_otp');
    Route::post('user/verify_otp', 'UserController@verify_otp');
    Route::post('user/verify_register', 'UserController@verify_register');
    Route::post('user/forget_password', 'UserController@forget_password');
    Route::post('user/check_phone', 'UserController@check_phone');
    //Luckynumber History
    Route::get('luckynumber_history/{type}', 'LuckyNumberController@luckyNumberHistory');
    //promo cashin
    Route::get('user/get_promo_cash_in', 'PromoCashInController@get');
    //Winner Users
    Route::get('winner_users/{type}', 'WinnerController@winnerUsers');
    //only user can access this api routes.
    Route::group(['middleware' => ['auth:api', 'scopes:user']], function () {
        Route::get('user/profile', 'UserController@profile');
        Route::post('user/profile_update', 'UserController@profile_update');
        Route::post('user/new_password', 'UserController@new_password');
        Route::get('user/cash_in_history', 'CashInController@cash_in_history');
        Route::get('user/cash_out_history', 'CashOutController@cash_out_history');
        Route::post('user/betting', 'BettingController@betting');
        Route::post('user/betting_c2d', 'BettingController@betting_c2d');
        Route::post('user/betting_3d', 'BettingController@betting_3d');
        Route::post('user/logout', 'UserController@logout');
        Route::get('user/bet_slip_history_2d', 'BetSlipController@bet_slip_history_2d');
        Route::get('user/bet_slip_history_c2d', 'BetSlipController@bet_slip_history_c2d');
        Route::get('user/bet_slip_history_3d', 'BetSlipController@bet_slip_history_3d');
        Route::get('user/refund_history', 'BetSlipController@refund_history');
        Route::post('user/save_device_token', 'NotiController@save_device_token');
        Route::post('user/lvl_2', 'UserController@lvl_2');

        //for mobile
        Route::get('user/banner_mobile', 'BannerController@banner_mobile');
        Route::get('user/block', 'UserController@block');
        Route::get('user/win-message/{id}', 'UserController@win_message');
        Route::post('user/status/{bet_id}', 'UserController@noti_status');
        // CashIn
        Route::post('/cash-in', [CashInController::class, 'cashin']);
        // CashOut
        Route::post('/cash-out', [CashOutController::class, 'cashout']);
        // for testing
        Route::post('user/betting_c2d_test', 'BettingController@betting_c2d_test');
    });

    //luckynumber filter
    Route::get('/dailylists', [LiveController::class, 'dailyList']);
    Route::post('/filter', [LiveController::class, 'filter_date']);
});

// Agent
Route::group(['namespace' => 'Api',], function () {
    Route::post('agent/login', 'AgentController@login');
    //only agent can access this api routes.
    Route::group(['middleware' => ['auth:api_agent', 'scopes:agent']], function () {
        Route::post('agent/create_user', 'AgentController@create_user');
        Route::get('agent/users', 'AgentController@agent_users');
        Route::get('agent/my_referral_his', 'AgentController@my_referral_his');
    });
});


Route::get('/dailylists', [LiveController::class, 'dailyList']);

Route::post('/filter', [LiveController::class, 'filter_date']);

Route::get('/tingo/get_num', [LiveController::class, 'live']);


//update
Route::post('/time_statics', [DashboardController::class, 'time_statics']);

Route::post('/daily_statics', [DashboardController::class, 'daily_statics']);

// Route::get('/testoff', [DashboardController::class, 'testoff']);

Route::post('/daily_grant_numbers', [BetSlipController::class, 'daily_all_bets']);

Route::post('/single_detail', [BetSlipController::class, 'single_bet_detail']);

Route::post('/daily_detail', [BetSlipController::class, 'daily_bet_detail']);

Route::post('/sma_grant_numbers/{id}', [BetSlipController::class, 'sma_section_grant_number']);

Route::post('/sma_grant_numbers_daily/{id}', [BetSlipController::class, 'sma_daily_grant_number']);

Route::post('/sma_single_detail/{id}', [BetSlipController::class, 'sma_single_detail']);

Route::post('/sma_daily_detail/{id}', [BetSlipController::class, 'sma_daily_detail']);

Route::post('/sma_section_statics/{id}', [BetSlipController::class, 'sma_section_statics']);

Route::post('/sma_daily_statics/{id}', [BetSlipController::class, 'sma_daily_statics']);

Route::post('/record_lists/{req}', [DashboardController::class, 'recordlists']);

Route::post('/sma_record_lists/{req}', [PaymentStatementController::class, 'smaLists']);

//payment statement route
Route::post('/superadmin_payment_statement/{req}', [DashboardController::class, 'superadminPaymentStatement']);
Route::post('/sma_agent_payment_statement/{req}', [DashboardController::class, 'smaAgentPaymentStatement']);

// CashIn Amount
Route::get('/cashin-amount', [CashInController::class, 'cashInAmount']);

// CashOut Amount
Route::get('/cashout-amount', [CashOutController::class, 'cashOutAmount']);


// AppSetting
Route::get('/app-setting', [SettingController::class, 'appSetting']);

//hide wallet version
Route::get('/hide-wallet-version', [SettingController::class, 'HideWalletVersion']);


// PaymentMethod
Route::get('/payment-method/show-cashin', [PaymentMethodController::class, 'showCashIn']);
Route::get('/payment-method/show-cashout', [PaymentMethodController::class, 'showCashOut']);
