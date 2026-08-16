<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 24)->default('planned');
            $table->unsignedInteger('target_families')->nullable();
            $table->decimal('budget', 14, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->string('location')->nullable();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'start_date', 'end_date']);
            $table->index('name');
        });

        Schema::create('campaign_organization', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->restrictOnDelete();
            $table->string('role', 32)->default('funder');
            $table->decimal('contribution_value', 14, 2)->nullable();
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->unique(['campaign_id', 'organization_id']);
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->foreignId('campaign_id')->nullable()->after('organization_id')->constrained()->nullOnDelete();
            $table->index(['campaign_id', 'status']);
        });

        Schema::table('distributions', function (Blueprint $table) {
            $table->foreignId('campaign_id')->nullable()->after('family_id')->constrained()->nullOnDelete();
            $table->index(['campaign_id', 'distribution_date']);
        });
    }

    public function down(): void
    {
        Schema::table('distributions', function (Blueprint $table) {
            $table->dropForeign(['campaign_id']);
            $table->dropIndex(['campaign_id', 'distribution_date']);
            $table->dropColumn('campaign_id');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropForeign(['campaign_id']);
            $table->dropIndex(['campaign_id', 'status']);
            $table->dropColumn('campaign_id');
        });

        Schema::dropIfExists('campaign_organization');
        Schema::dropIfExists('campaigns');
    }
};
