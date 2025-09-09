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
        Schema::create('contract_additionals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fk_contract_id')->constrained('contracts');
            $table->foreignId('fk_additional_id')->constrained('additionals');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contract_additionals');
    }
};
