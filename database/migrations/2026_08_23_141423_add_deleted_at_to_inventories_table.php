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
        // The production database already had this column added outside of migration
        // history (schema drift) — guard so this migration is safe to run on both that
        // database and a fresh one (e.g. the SQLite test database).
        if (! Schema::hasColumn('inventories', 'deleted_at')) {
            Schema::table('inventories', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('inventories', 'deleted_at')) {
            Schema::table('inventories', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
