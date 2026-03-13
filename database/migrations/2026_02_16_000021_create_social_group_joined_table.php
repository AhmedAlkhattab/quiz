<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_group_joined', function (Blueprint $table) {
            $table->increments('join_id');
            $table->integer('sg_id');
            $table->integer('uid');
            $table->timestamp('joined_date')->useCurrent();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_group_joined');
    }
};
