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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->date('write_date');
            $table->date('delivery_date');
            $table->date('receive_date')->nullable();
            $table->date('end_date');//->nullable();
            $table->double('daily_limit')->nullable()->default(200);
            $table->double('delivery_odometer');
            $table->double('receive_odometer')->nullable();
            $table->double('additional_hour_fee')->nullable();
            $table->double('additional_consumption_fee')->nullable();
            $table->boolean('state')->default(1)->index('contract_state');//'open');
            // $table->string('type')->nullable();
            $table->longText('note')->nullable()->default('No Comment');
            $table->foreignId('fk_rent_id')->nullable()->constrained('rents');
            $table->foreignId('fk_reservation_id')->nullable()->constrained('reservations');
            $table->foreignId('fk_car_id')->constrained('cars');
            $table->foreignId('fk_receive_emp_id')->nullable()->constrained('employees');
            $table->foreignId('fk_delivery_emp_id')->constrained('employees');
            $table->foreignId('fk_create_emp_id')->constrained('employees');
            $table->foreignId('fk_modify_emp_id')->nullable()->constrained('employees');
            $table->foreignId('fk_driver_id')->nullable()->constrained('drivers');
            $table->foreignId('fk_user_id')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
             $index_exists = collect(DB::select("SHOW INDEXES FROM contracts"))->pluck('Key_name')->contains('contract_state');
            if ($index_exists) {
                    $table->dropIndex(['contract_state']); 
            }
        });
        Schema::dropIfExists('contracts');
    }
};
