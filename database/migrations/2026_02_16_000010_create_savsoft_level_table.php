<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_level', function (Blueprint $table) {
            $table->increments('lid');
            $table->string('level_name', 1000);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_level');
    }
};
