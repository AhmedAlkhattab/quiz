<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_material', function (Blueprint $table) {
            $table->increments('stid');
            $table->string('title', 100);
            $table->text('study_description');
            $table->string('gids', 100);
            $table->integer('cid');
            $table->timestamp('created_date')->useCurrent();
            $table->integer('created_by');
            $table->string('attachment', 1000);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_material');
    }
};
