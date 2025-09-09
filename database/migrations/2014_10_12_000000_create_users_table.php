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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('full_name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->date('birth_date');
            $table->string('address');
            $table->string('gender');
            $table->double('rate')->default(-1);
            $table->string('phone_number');
            $table->string('mobile_number');
            $table->string('type')->default('Normal');
            $table->date('license_expiry_date')->nullable();
            $table->string('driving_license_number')->unique()->nullable();
            $table->string('national_identity_number')->unique();
            $table->text('fcm_token')->default('d1ImCGg-QrGaTwvNkH1YDX:APA91bFAvpTo_vcg7ONEMnEBfnji1EWCVIdknd83P5sMl-jfwfktVVgwXHLymbLL8O0UjZ6r9QA50RPvRVp_62KtcY0efjbPVSS2Kupp95QlQAsfsFFtU6lfzHxWkNWqJOvws89qLVlj');
            // $table->rememberToken();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
