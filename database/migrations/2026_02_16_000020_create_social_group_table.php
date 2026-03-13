<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_group', function (Blueprint $table) {
            $table->increments('sg_id');
            $table->string('sg_name', 30);
            $table->string('about', 1000);
            $table->string('sg_status', 100)->default("Public");
            $table->integer('no_member');
            $table->timestamp('created_date')->useCurrent();
            $table->integer('created_by')->default("1");

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_group');
    }
};
