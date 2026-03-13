<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_group', function (Blueprint $table) {
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('group_id');
            $table->primary(['category_id', 'group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_group');
    }
};
