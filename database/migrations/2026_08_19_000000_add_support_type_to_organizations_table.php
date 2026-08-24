<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            // How the organization delivers its support: straight cash/financial
            // support, or earmarked vouchers/coupons redeemed against a warehouse.
            $table->string('support_type', 16)->default('financial')->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn('support_type');
        });
    }
};
