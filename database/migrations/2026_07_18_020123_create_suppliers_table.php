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
        Schema::create('pos_suppliers', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->text('phone');
            $table->text('email');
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
        Schema::dropIfExists('pos_suppliers');
    }
};
