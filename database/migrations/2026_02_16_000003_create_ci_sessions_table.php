<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ci_sessions', function (Blueprint $table) {
            $table->string('id', 40)->default("0");
            $table->string('ip_address', 45)->default("0");
            $table->text('data');
            $table->timestamp('timestamp')->useCurrent();
            $table->primary('id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ci_sessions');
    }
};
