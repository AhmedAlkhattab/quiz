<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_group', function (Blueprint $table) {
            $table->increments('gid');
            $table->string('group_name', 1000);
            $table->float('price');
            $table->integer('valid_for_days')->default("0");
            $table->text('description');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_group');
    }
};
