<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_users_custom', function (Blueprint $table) {
            $table->increments('c_id');
            $table->integer('field_id');
            $table->integer('uid');
            $table->string('field_values', 100);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_users_custom');
    }
};
