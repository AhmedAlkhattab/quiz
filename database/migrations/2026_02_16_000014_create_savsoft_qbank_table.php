<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_qbank', function (Blueprint $table) {
            $table->increments('qid');
            $table->string('question_type', 100)->default("'Multiple");
            $table->text('question');
            $table->text('description');
            $table->text('question1')->nullable();
            $table->text('description1')->nullable();
            $table->integer('cid');
            $table->integer('lid');
            $table->integer('no_time_served')->default("0");
            $table->integer('no_time_corrected')->default("0");
            $table->integer('no_time_incorrected')->default("0");
            $table->integer('no_time_unattempted')->default("0");
            $table->integer('inserted_by');
            $table->string('inserted_by_name', 100)->nullable();
            $table->text('paragraph')->nullable();
            $table->text('paragraph1')->nullable();
            $table->integer('parent_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_qbank');
    }
};
