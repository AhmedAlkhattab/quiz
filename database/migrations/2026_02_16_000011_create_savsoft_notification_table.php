<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_notification', function (Blueprint $table) {
            $table->increments('nid');
            $table->timestamp('notification_date')->useCurrent();
            $table->string('title', 100)->nullable();
            $table->string('message', 1000)->nullable();
            $table->string('click_action', 100)->nullable();
            $table->string('notification_to', 1000)->nullable();
            $table->text('response')->nullable();
            $table->integer('uid');
            $table->integer('viewed');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_notification');
    }
};
