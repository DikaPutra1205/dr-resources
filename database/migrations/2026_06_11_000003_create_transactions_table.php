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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_game_account_id')
                  ->constrained('game_accounts')
                  ->cascadeOnDelete();
            $table->string('to_name');
            $table->bigInteger('food_sent')->default(0);
            $table->bigInteger('wood_sent')->default(0);
            $table->bigInteger('stone_sent')->default(0);
            $table->bigInteger('gold_sent')->default(0);
            $table->bigInteger('food_received')->default(0);
            $table->bigInteger('wood_received')->default(0);
            $table->bigInteger('stone_received')->default(0);
            $table->bigInteger('gold_received')->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->unsignedInteger('total_trips')->default(0);
            $table->decimal('estimated_value', 15, 2)->default(0)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
