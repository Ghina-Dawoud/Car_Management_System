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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->dateTime('receive_date');
            $table->dateTime('delivery_date');
            $table->string('delivery_location')->default('null');
            $table->longText('license_image');
            $table->string('driver_name')->nullable();
            $table->string('state')->default('انتظار');
            $table->longText('file')->default('null');
            $table->longText('note')->default('No Comment');
            $table->longText('flight_ticket_or_passport_image');
            $table->foreignId('fk_user_id')->constrained('users');
            $table->foreignId('fk_car_id')->constrained('cars');
            $table->foreignId('fk_employee_id')->nullable()->constrained('employees') ;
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
        Schema::dropIfExists('reservations');
    }
};
