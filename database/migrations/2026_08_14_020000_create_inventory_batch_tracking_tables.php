<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained()->cascadeOnDelete();
            $table->nullableMorphs('source');
            $table->string('batch_number')->nullable();
            $table->unsignedInteger('quantity_received');
            $table->unsignedInteger('quantity_remaining');
            $table->date('expiry_date')->nullable();
            $table->timestamp('received_at');
            $table->string('status', 24)->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->index(['inventory_id', 'status', 'expiry_date'], 'inventory_batches_fefo_index');
            $table->index('batch_number');
        });

        Schema::create('distribution_batch_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_batch_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();

            $table->unique(['distribution_id', 'inventory_batch_id'], 'distribution_batch_unique');
            $table->index(['inventory_batch_id', 'created_at'], 'batch_allocations_history_index');
        });

        Schema::table('donation_items', function (Blueprint $table) {
            $table->foreignId('inventory_batch_id')->nullable()->after('inventory_id')
                ->constrained('inventory_batches')->nullOnDelete();
        });

        $now = now();
        DB::table('inventories')
            ->select(['id', 'quantity', 'expiry_date', 'created_at'])
            ->where('quantity', '>', 0)
            ->orderBy('id')
            ->chunkById(500, function ($inventories) use ($now) {
                $rows = [];
                foreach ($inventories as $inventory) {
                    $rows[] = [
                        'inventory_id' => $inventory->id,
                        'source_type' => null,
                        'source_id' => null,
                        'batch_number' => sprintf('LEGACY-%06d', $inventory->id),
                        'quantity_received' => $inventory->quantity,
                        'quantity_remaining' => $inventory->quantity,
                        'expiry_date' => $inventory->expiry_date,
                        'received_at' => $inventory->created_at ?: $now,
                        'status' => 'active',
                        'created_by' => null,
                        'notes' => 'رصيد مرحّل قبل تفعيل نظام الدفعات',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                DB::table('inventory_batches')->insert($rows);
            });
    }

    public function down(): void
    {
        Schema::table('donation_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('inventory_batch_id');
        });
        Schema::dropIfExists('distribution_batch_allocations');
        Schema::dropIfExists('inventory_batches');
    }
};
