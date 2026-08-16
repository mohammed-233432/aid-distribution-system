<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('role');
            $table->json('permission_overrides')->nullable()->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('permission_overrides');
            $table->timestamp('deactivated_at')->nullable()->after('last_login_at');
            $table->foreignId('deactivated_by')->nullable()->after('deactivated_at')->constrained('users')->nullOnDelete();
            $table->index(['role', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['deactivated_by']);
            $table->dropIndex(['role', 'is_active']);
            $table->dropColumn(['is_active', 'permission_overrides', 'last_login_at', 'deactivated_at', 'deactivated_by']);
        });
    }
};
