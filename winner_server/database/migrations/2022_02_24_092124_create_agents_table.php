<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('super_admin_id')->nullable();
            $table->string('name');
            $table->string('phone');
            $table->string('password');
            $table->string('image')->nullable();
            $table->integer('twodpercent')->default('0');
            $table->integer('threedpercent')->default('0');
            $table->integer('cryptonpercent')->default('0');
            $table->integer('role')->default('4');
            $table->integer('block')->default('0');
            $table->bigInteger('city_id');
            $table->integer('commission')->default('0');
            $table->integer('refer_count')->nullable();
            $table->integer('referral_id')->nullable();
            $table->string('referral')->nullable();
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
        Schema::dropIfExists('agents');
    }
}
