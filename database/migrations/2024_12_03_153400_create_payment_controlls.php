<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_controlls', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('user_id')->nullable();
            $table->smallInteger('barber_id')->nullable();
            $table->smallInteger('service_id')->nullable();
            $table->smallInteger('schedule_id')->nullable();
            $table->smallInteger('checkout_id')->nullable();
            $table->smallInteger('status')->default(0)->nullable();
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
        Schema::dropIfExists('payment_controlls');
    }
};
