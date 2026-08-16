<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('families', function (Blueprint $table) {
            $table->index('family_name');
            $table->index('qr_code');
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->index('item_name');
            $table->index('warehouse_id');
            $table->index('expiry_date');
        });

        Schema::table('distributions', function (Blueprint $table) {
            $table->index('distribution_date');
            $table->index(['family_id', 'distribution_date']);
            $table->index('item_id');
            $table->index('user_id');
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->index('warehouse_name');
        });
    }

    public function down(): void
    {
        Schema::table('families', function (Blueprint $table) {
            $table->dropIndex(['family_name']);
            $table->dropIndex(['qr_code']);
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->dropIndex(['item_name']);
            $table->dropIndex(['warehouse_id']);
            $table->dropIndex(['expiry_date']);
        });

        Schema::table('distributions', function (Blueprint $table) {
            $table->dropIndex(['distribution_date']);
            $table->dropIndex(['family_id', 'distribution_date']);
            $table->dropIndex(['item_id']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropIndex(['warehouse_name']);
        });
    }
};
