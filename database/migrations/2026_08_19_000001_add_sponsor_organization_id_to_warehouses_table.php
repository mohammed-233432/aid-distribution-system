<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            // Set automatically when a voucher/coupon-support donation tied to this
            // warehouse is received — see DonationController::receive().
            $table->foreignId('sponsor_organization_id')->nullable()
                ->after('location')
                ->constrained('organizations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sponsor_organization_id');
        });
    }
};
