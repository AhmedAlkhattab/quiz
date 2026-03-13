<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoftquiz_custom_form', function (Blueprint $table) {
            $table->increments('field_id');
            $table->string('field_title', 100);
            $table->string('field_type', 100)->default("text");
            $table->string('field_validate', 1000)->default("pattern=\"[A-Za-z0-9]{1,100}\"");
            $table->string('field_value', 100)->nullable();
            $table->string('display_at', 100)->default("Registration");

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoftquiz_custom_form');
    }
};
