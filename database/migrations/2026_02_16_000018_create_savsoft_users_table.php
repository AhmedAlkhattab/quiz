<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_users', function (Blueprint $table) {
            $table->increments('uid');
            $table->string('password', 1000);
            $table->string('email', 100)->nullable();
            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('contact_no', 1000)->nullable();
            $table->string('connection_key', 1000)->nullable();
            $table->string('gid', 100)->default("1");
            $table->integer('su')->default("0");
            $table->integer('inserted_by')->default("0");
            $table->integer('subscription_expired')->default("0");
            $table->integer('verify_code')->default("0");
            $table->string('wp_user', 100)->nullable();
            $table->timestamp('registered_date')->useCurrent();
            $table->string('photo', 1000)->nullable();
            $table->string('user_status', 100)->default("Active");
            $table->string('web_token', 1000)->nullable();
            $table->string('android_token', 1000)->nullable();
            $table->string('skype_id', 100)->nullable();
            $table->string('time_zone', 100)->nullable()->default("Asia/Kolkata");

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_users');
    }
};
