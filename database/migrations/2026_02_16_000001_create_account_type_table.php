<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_type', function (Blueprint $table) {
            $table->increments('account_id');
            $table->string('users', 1000)->nullable();
            $table->string('quiz', 1000)->nullable();
            $table->string('results', 1000)->nullable();
            $table->string('questions', 1000)->nullable();
            $table->string('account_name', 1000)->nullable();
            $table->string('setting', 100)->nullable();
            $table->string('study_material', 1000);
            $table->string('appointment', 1000);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_type');
    }
};
