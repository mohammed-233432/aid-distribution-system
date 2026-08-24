<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('families', 'deleted_at')) {
            Schema::table('families', fn (Blueprint $table) => $table->softDeletes());
        }

        if (! Schema::hasColumn('distributions', 'status')) {
            Schema::table('distributions', fn (Blueprint $table) => $table
                ->string('status', 24)->default('completed')->after('distribution_date')->index());
        }
        if (! Schema::hasColumn('distributions', 'cancelled_by')) {
            Schema::table('distributions', fn (Blueprint $table) => $table
                ->foreignId('cancelled_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete());
        }
        if (! Schema::hasColumn('distributions', 'cancelled_at')) {
            Schema::table('distributions', fn (Blueprint $table) => $table
                ->timestamp('cancelled_at')->nullable()->after('cancelled_by'));
        }
        if (! Schema::hasColumn('distributions', 'cancellation_reason')) {
            Schema::table('distributions', fn (Blueprint $table) => $table
                ->text('cancellation_reason')->nullable()->after('cancelled_at'));
        }

        if (! Schema::hasColumn('donations', 'cancelled_by')) {
            Schema::table('donations', fn (Blueprint $table) => $table
                ->foreignId('cancelled_by')->nullable()->after('received_by')->constrained('users')->nullOnDelete());
        }
        if (! Schema::hasColumn('donations', 'cancelled_at')) {
            Schema::table('donations', fn (Blueprint $table) => $table
                ->timestamp('cancelled_at')->nullable()->after('received_at'));
        }
        if (! Schema::hasColumn('donations', 'cancellation_reason')) {
            Schema::table('donations', fn (Blueprint $table) => $table
                ->text('cancellation_reason')->nullable()->after('cancelled_at'));
        }

        DB::table('distributions')->where('status', '!=', 'cancelled')->update(['status' => 'completed']);
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancelled_by');
            $table->dropColumn(['cancelled_at', 'cancellation_reason']);
        });

        Schema::table('distributions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancelled_by');
            $table->dropColumn(['status', 'cancelled_at', 'cancellation_reason']);
        });

        Schema::table('families', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
