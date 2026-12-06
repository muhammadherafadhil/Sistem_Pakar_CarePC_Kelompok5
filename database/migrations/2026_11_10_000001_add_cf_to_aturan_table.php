<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('aturan', 'cf')) {
            Schema::table('aturan', function (Blueprint $table) {
                // Certainty Factor: tingkat keyakinan aturan (0.00 - 1.00)
                $table->decimal('cf', 3, 2)->default(0.5)->after('penyebab_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('aturan', 'cf')) {
            Schema::table('aturan', function (Blueprint $table) {
                $table->dropColumn('cf');
            });
        }
    }
};
