<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_accounts', function (Blueprint $table) {
            $table->foreignId('kingdom_id')->nullable()->after('user_id')
                  ->constrained('kingdoms')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('game_accounts', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Kingdom::class);
            $table->dropColumn('kingdom_id');
        });
    }
};
