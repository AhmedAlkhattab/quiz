<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trainees', function (Blueprint $table) {
            $table->id();

            $table->string('email')->unique();
            $table->string('password'); // نخزنها كنص حسب نظامك الحالي (لا نغير التشفير الآن)
            $table->string('first_name');
            $table->string('last_name');
            $table->string('training_no')->unique();     // الرقم التدريبي
            $table->string('specialty_name');            // اسم التخصص
            $table->string('department_name');           // اسم القسم
            $table->string('gid', 100)->default('');
            $table->integer('su')->default("0");
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainees');
    }
};
