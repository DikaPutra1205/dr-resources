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
        Schema::create('resource_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_account_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('food')->default(0);
            $table->bigInteger('wood')->default(0);
            $table->bigInteger('stone')->default(0);
            $table->bigInteger('gold')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_stocks');
    }
};
