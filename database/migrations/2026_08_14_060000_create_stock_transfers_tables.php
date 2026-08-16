<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('transfer_number', 40)->unique();
            $table->foreignId('source_warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->foreignId('destination_warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->string('status', 24)->default('draft');
            $table->date('transfer_date');
            $table->date('expected_arrival_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('dispatched_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('notes')->nullable();
            $table->text('receipt_notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'transfer_date']);
            $table->index(['source_warehouse_id', 'status']);
            $table->index(['destination_warehouse_id', 'status']);
        });

        Schema::create('stock_transfer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_transfer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('source_inventory_id')->nullable()->constrained('inventories')->nullOnDelete();
            $table->foreignId('destination_inventory_id')->nullable()->constrained('inventories')->nullOnDelete();
            $table->string('item_name');
            $table->unsignedInteger('quantity');
            $table->timestamps();

            $table->unique(['stock_transfer_id', 'source_inventory_id'], 'stock_transfer_source_item_unique');
        });

        Schema::create('stock_transfer_batch_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_transfer_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('source_batch_id')->nullable()->constrained('inventory_batches')->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();

            $table->index(['stock_transfer_item_id', 'source_batch_id'], 'stock_transfer_batch_item_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfer_batch_allocations');
        Schema::dropIfExists('stock_transfer_items');
        Schema::dropIfExists('stock_transfers');
    }
};
