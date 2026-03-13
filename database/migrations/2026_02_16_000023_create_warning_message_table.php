<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warning_message', function (Blueprint $table) {
            $table->increments('wid');
            $table->integer('rid');
            $table->integer('uid');
            $table->integer('warning_time');
            $table->string('warning_message', 1000);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warning_message');
    }
};
