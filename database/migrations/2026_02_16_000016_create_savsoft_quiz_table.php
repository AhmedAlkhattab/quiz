<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_quiz', function (Blueprint $table) {
            $table->increments('quid');
            $table->string('quiz_name', 1000);
            $table->text('description');
            $table->integer('start_date');
            $table->integer('end_date');
            $table->text('gids');
            $table->text('qids');
            $table->integer('noq');
            $table->text('correct_score');
            $table->text('incorrect_score');
            $table->text('ip_address');
            $table->integer('duration')->default("10");
            $table->integer('maximum_attempts')->default("1");
            $table->float('pass_percentage')->default("50");
            $table->integer('view_answer')->default("1");
            $table->integer('camera_req')->default("1");
            $table->integer('question_selection')->default("1");
            $table->integer('gen_certificate')->default("0");
            $table->text('certificate_text')->nullable();
            $table->integer('with_login')->default("1");
            $table->string('quiz_template', 100)->default("Default");
            $table->string('uids', 1000)->nullable();
            $table->integer('inserted_by')->default("1");
            $table->string('inserted_by_name', 100)->nullable()->default("Admin");
            $table->integer('show_chart_rank')->default("1");
            $table->float('quiz_price')->default("0");
            $table->unsignedInteger('cid')->default(0);

        });
    }

   public function down(): void
    {
        Schema::table('savsoft_quiz', function (Blueprint $table) {
            $table->dropColumn('cid');
        });
    }
};
