<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['agent'],'namespace' => 'Agent','prefix' => 'agent'], function() {

    Route::get('dashboard','HomeController@dashboard');

    Route::get('referhistory','AgentUserController@referhistory');
    Route::get('refrealuser','AgentUserController@index');
    Route::get('refrealuser/create','AgentUserController@create');
    Route::post('refrealuser/store','AgentUserController@store');

    Route::resource('profile','ProfileController')->middleware('profile_check');
  
    Route::get('agentwidthdraw','AgentWidthdrawController@agentwidthdraw_history');
    Route::get('createwidthdraw','AgentWidthdrawController@createwidthdraw');
    Route::post('storewidthdraw/{key}','AgentWidthdrawController@storewidthdraw');

});
