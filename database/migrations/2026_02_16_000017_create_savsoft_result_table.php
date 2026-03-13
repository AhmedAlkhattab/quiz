<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_result', function (Blueprint $table) {
            $table->increments('rid');
            $table->integer('quid');
            $table->integer('uid');
            $table->string('result_status', 100)->default("Open");
            $table->integer('start_time');
            $table->integer('end_time');
            $table->text('categories');
            $table->text('category_range');
            $table->text('r_qids');
            $table->text('individual_time');
            $table->integer('total_time')->default("0");
            $table->float('score_obtained')->default("0");
            $table->float('percentage_obtained')->default("0");
            $table->string('attempted_ip', 100);
            $table->text('score_individual');
            $table->string('photo', 100);
            $table->integer('manual_valuation')->default("0");

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_result');
    }
};
