<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pos_payments', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->id();
            $table->integer('order_id');
            $table->decimal('paid_amount', 10, 3);
            $table->decimal('balance', 10, 3);
            $table->string('pay_method')->default('cash');
            $table->integer('user_id');
            $table->date('transaction_date');
            $table->decimal('transaction_amount', 10, 3);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_payments');
    }
};
