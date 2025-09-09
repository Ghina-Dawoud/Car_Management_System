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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->longText('image');
            $table->double('key')->unique(); //
            $table->string('type');       
            $table->integer('daily_fee');  
            $table->string('color');
            $table->string('class');
            $table->string('model');
            $table->string('owner')->nullable()->defulte('شركة الإرتقاء للتجارة ');
            $table->string('fuel_Type');
            $table->integer('vehicle_code')->unique();
            $table->integer('plate_number')->unique();
            $table->integer('seats_number');
            $table->string('engine_number')->unique();
            // $table->integer('introduction_year')->default(DB::raw('YEAR(CURRENT_TIMESTAMP)'));
            $table->integer('manufacture_year');
            $table->date('check_date');
            $table->string('chaseh_number')->unique();
            $table->string('insurance_contract_number');
            $table->date('insurance_contract_write_date');
            $table->string('insurance_company_name');
            $table->boolean('automatic');
            $table->boolean('navigation_system');
            $table->boolean('sunroof');
            $table->boolean('four_wheel_drive');
            $table->integer('guarantee_fee');
            $table->boolean('need_maintenance');
            $table->longText('description')->nullable()->default(null);
            $table->longText('note')->nullable()->default('No Comment');
            $table->timestamps(); //created at & updated at
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cars');
    }
};
