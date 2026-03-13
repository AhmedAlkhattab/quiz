<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoftquiz_setting', function (Blueprint $table) {
            $table->increments('setting_id');
            $table->string('setting_name', 1000);
            $table->string('setting_value', 1000)->nullable()->default("true");
            $table->string('setting_group_name', 100)->default("General");
            $table->integer('order_by');
            $table->string('setting_description', 1000)->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoftquiz_setting');
    }
};
