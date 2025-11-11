<?php

use CasinoGames\Facade\CasinoGames;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use App\Models\SectionCrypto2d;
use App\Models\LuckyNumber;
use App\Invoker\invokeC2D;
use App\Http\Controllers\SuperAdmin\LuckyNumberController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/','HomeController@index');
//Logout
Route::get('logout','HomeController@logout');

//Login
Route::get('login','HomeController@login')->middleware('login_check');
Route::post('check','HomeController@check');

require __DIR__ . '/super_admin.php';
require __DIR__ . '/user.php';
require __DIR__ . '/agent.php';

Route::get('/luckynumber', function () {
  $ch = curl_init();
  $url = 'https://api.lucky8.website/api/luckynumber';
  //$url ='https://api.thaistock2d.com/live';
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_HEADER, 0);
  $data = curl_exec($ch);
  $res= json_decode($data, true);
 
  $section='09:02 pm';
  $newsection = date('H:i A', strtotime($section. ' -2 minutes'));

  foreach ($res as $key => $value) {
    $lntime=date('H:i A', strtotime($value['section']. ' 0 minutes'));
    if( $lntime == $newsection){
       $two_D = $value['number'];
       $datasection = $value['section'];

    }
  }
 
  $diffWithGMT = 6 * 60 * 60 + 30 * 60; // GMT + 06:30 ( Myanmar Time Zone )
  $date = gmdate('Y-m-d', time() + $diffWithGMT);
  // to store lucky number and save on autorecord
  $same_data_lucky = DB::table('lucky_numbers')
      ->where('section', $datasection)
      ->where('create_date', $date)
      ->where('category_id', 3) // Crypto 2D
      ->first();
  if (empty($same_data_lucky)) {
      $lucky = new LuckyNumber();
      $lucky->lucky_number = $two_D;
      $lucky->section = $datasection;
      $lucky->create_date = $date;
      $lucky->approve = 1;
      $lucky->category_id = 3; // Crypto 2D
      $lucky->save();

      // Approve Lucky Number
      $LuckyController = new LuckyNumberController();
      $LuckyController->approve_c2d($lucky);
  }
});

