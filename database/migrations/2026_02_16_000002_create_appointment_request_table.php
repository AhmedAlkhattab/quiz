<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_request', function (Blueprint $table) {
            $table->increments('appointment_id');
            $table->integer('request_by');
            $table->integer('to_id');
            $table->timestamp('appointment_timing')->useCurrent();
            $table->string('appointment_time_zone', 100)->default("Asia/Kolkata");
            $table->string('appointment_status', 100)->default("Pending");

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_request');
    }
};
