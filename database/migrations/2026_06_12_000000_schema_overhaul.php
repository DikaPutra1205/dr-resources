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
        // Drop old tables
        Schema::dropIfExists('transaction_details');
        Schema::dropIfExists('transactions');

        // Recreate transactions table
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('to_name');
            $table->text('notes')->nullable();
            $table->timestamp('sent_at')->useCurrent();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->bigInteger('total_food_sent')->default(0);
            $table->bigInteger('total_wood_sent')->default(0);
            $table->bigInteger('total_stone_sent')->default(0);
            $table->bigInteger('total_gold_sent')->default(0);
            $table->bigInteger('total_food_received')->default(0);
            $table->bigInteger('total_wood_received')->default(0);
            $table->bigInteger('total_stone_received')->default(0);
            $table->bigInteger('total_gold_received')->default(0);
            $table->decimal('total_estimated_value', 15, 2)->default(0);
            $table->timestamps();
        });

        // Create transaction_contributions table
        Schema::create('transaction_contributions', function (Blueprint $table) {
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
            $table->decimal('tax_rate', 5, 2);
            $table->unsignedInteger('total_trips');
            $table->json('trip_details')->nullable();
            $table->timestamps();
        });

        // Add kingdom (string/nullable) to game_accounts table
        Schema::table('game_accounts', function (Blueprint $table) {
            $table->string('kingdom')->nullable()->after('kingdom_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_accounts', function (Blueprint $table) {
            $table->dropColumn('kingdom');
        });

        Schema::dropIfExists('transaction_contributions');
        Schema::dropIfExists('transactions');
    }
};
