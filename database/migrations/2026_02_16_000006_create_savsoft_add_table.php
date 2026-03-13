<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_add', function (Blueprint $table) {
            $table->increments('add_id');
            $table->text('advertisement_code');
            $table->string('banner', 1000);
            $table->string('banner_link', 1000)->nullable();
            $table->string('position', 100);
            $table->string('add_status', 100)->default("Active");

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_add');
    }
};
