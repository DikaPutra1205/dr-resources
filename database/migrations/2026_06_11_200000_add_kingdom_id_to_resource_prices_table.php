<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resource_prices', function (Blueprint $table) {
            // Drop the old unique constraint on resource alone
            $table->dropUnique(['resource']);
            // Add kingdom_id (nullable = global price when null)
            $table->foreignId('kingdom_id')->nullable()->after('id')
                ->constrained('kingdoms')->nullOnDelete();
            // New unique: resource+kingdom (null kingdom = global)
            $table->unique(['resource', 'kingdom_id']);
        });
    }

    public function down(): void
    {
        Schema::table('resource_prices', function (Blueprint $table) {
            $table->dropUnique(['resource', 'kingdom_id']);
            $table->dropForeign(['kingdom_id']);
            $table->dropColumn('kingdom_id');
            $table->unique(['resource']);
        });
    }
};
