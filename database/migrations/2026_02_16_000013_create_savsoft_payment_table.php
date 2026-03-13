<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savsoft_payment', function (Blueprint $table) {
            $table->increments('pid');
            $table->integer('uid');
            $table->integer('gid');
            $table->integer('quid')->default("0");
            $table->float('amount');
            $table->integer('paid_date');
            $table->string('payment_gateway', 100)->default("Paypal");
            $table->string('payment_status', 100)->default("Pending");
            $table->string('transaction_id', 1000);
            $table->text('other_data')->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savsoft_payment');
    }
};
