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
        Schema::create('reservation_additionals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fk_reservation_id')->constrained('reservations');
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
        Schema::dropIfExists('reservation_additionals');
    }
};
