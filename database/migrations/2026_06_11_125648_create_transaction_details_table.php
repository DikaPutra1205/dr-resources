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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('game_account_id')->constrained('game_accounts')->cascadeOnDelete();
            $table->bigInteger('food_sent')->default(0);
            $table->bigInteger('wood_sent')->default(0);
            $table->bigInteger('stone_sent')->default(0);
            $table->bigInteger('gold_sent')->default(0);
            $table->bigInteger('food_received')->default(0);
            $table->bigInteger('wood_received')->default(0);
            $table->bigInteger('stone_received')->default(0);
            $table->bigInteger('gold_received')->default(0);
            $table->unsignedInteger('total_trips')->default(0);
            $table->timestamps();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('tax_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('tax_rate', 5, 2)->default(0)->after('gold_received');
        });

        Schema::dropIfExists('transaction_details');
    }
};
