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
        Schema::create('pos_companies', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->id();
            $table->string('name')->default('Pos gct 12');
            $table->string('address')->default('Pos gct address');
            $table->string('phone')->default('+855 12 856 917');
            $table->string('email')->default('limvichet917@gmail.com');
            $table->string('fax')->default('+855 12 856 917');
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
        Schema::dropIfExists('pos_companies');
    }
};
