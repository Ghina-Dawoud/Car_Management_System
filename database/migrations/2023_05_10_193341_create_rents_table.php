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
        Schema::create('rents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fk_user_id')->constrained('users');
            $table->foreignId('fk_car_id')->constrained('cars');
            $table->foreignId('fk_employee_id')->nullable()->constrained('employees')->nullable();
            $table->string('state')->default('انتظار');
            $table->dateTime('receive_date');
            $table->dateTime('delivery_date');
            $table->longText('license_image');
            $table->string('driver_name')->nullable();
            $table->longText('file')->nullable();
            $table->longText('note')->default('No Comment');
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
        Schema::dropIfExists('rents');
    }
};
