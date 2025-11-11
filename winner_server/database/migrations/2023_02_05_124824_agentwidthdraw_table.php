<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AgentwidthdrawTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agent_widthdraw', function (Blueprint $table) {
            $table->id();
            $table->integer('read')->default('0');
            $table->unsignedBigInteger('agent_id');
            $table->foreign('agent_id')->references('id')->on('agents')->onDelete('cascade');
            $table->unsignedBigInteger('payment_id');
            $table->foreign('payment_id')->references('id')->on('payment_methods')->onDelete('cascade');
            $table->decimal('amount', 20, 2)->default('0');
            $table->string('account_name')->nullable();
            $table->string('user_phone')->nullable();
            $table->text('message')->nullable();
            $table->decimal('old_amount', 20, 2);
            $table->enum('status', ['Pending', 'Reject', 'Approve'])->default('Pending');
            $table->date('date')->nullable();
            $table->time('time')->nullable();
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
        Schema::dropIfExists('agent_widthdraw');
    }
}
