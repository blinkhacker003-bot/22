<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDailyStaticCrypto2DSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('daily_statics_c2d', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('all_bet_amount');
            $table->bigInteger('total_reward');
            $table->bigInteger('profit');
            $table->bigInteger('agent_referral');
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('daily_statics_c2d');
    }
}
