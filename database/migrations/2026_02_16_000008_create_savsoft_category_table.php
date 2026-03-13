<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_category', function (Blueprint $table) {
            $table->increments('cid');
            $table->string('category_name', 1000);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_category');
    }
};
