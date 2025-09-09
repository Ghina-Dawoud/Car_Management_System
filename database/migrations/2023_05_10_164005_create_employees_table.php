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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('name');
            $table->string('gender');
            $table->string('password')->nullable();
            $table->string('mobile_number');
            $table->biginteger('national_identity_number')->unique();
            $table->date('employment_date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->date('employment_termination_date')->nullable();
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
        Schema::dropIfExists('employees');
    }
};
