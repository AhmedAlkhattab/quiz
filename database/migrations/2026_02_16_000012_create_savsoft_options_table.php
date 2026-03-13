<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_options', function (Blueprint $table) {
            $table->increments('oid');
            $table->integer('qid');
            $table->text('q_option');
            $table->string('q_option_match', 1000)->nullable();
            $table->text('q_option1');
            $table->float('score')->default("0");
            $table->text('q_option_match1');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_options');
    }
};
