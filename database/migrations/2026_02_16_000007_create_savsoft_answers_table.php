<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_answers', function (Blueprint $table) {
            $table->increments('aid');
            $table->integer('qid');
            $table->text('q_option');
            $table->integer('uid');
            $table->float('score_u')->default("0");
            $table->integer('rid');
            $table->integer('qn');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_answers');
    }
};
