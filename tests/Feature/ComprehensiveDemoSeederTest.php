<?php

namespace Tests\Feature;

use Database\Seeders\ComprehensiveDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ComprehensiveDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_populates_connected_domain_tables_without_duplicates(): void
    {
        $this->seed(ComprehensiveDemoSeeder::class);

        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('organizations', 6);
        $this->assertDatabaseCount('organization_contacts', 6);
        $this->assertDatabaseCount('campaigns', 4);
        $this->assertDatabaseCount('campaign_organization', 8);
        $this->assertDatabaseCount('donations', 8);
        $this->assertDatabaseCount('donation_items', 8);
        $this->assertDatabaseCount('distributions', 12);
        $this->assertDatabaseCount('distribution_batch_allocations', 12);
        $this->assertDatabaseCount('stock_transfers', 3);
        $this->assertDatabaseCount('stock_transfer_items', 3);
        $this->assertDatabaseCount('stock_transfer_batch_allocations', 2);
        $this->assertDatabaseCount('system_settings', 5);
        $this->assertDatabaseCount('stock_counts', 3);
        $this->assertDatabaseCount('stock_count_items', 7);
        $this->assertDatabaseCount('audit_logs', 36);
        $this->assertDatabaseCount('activity_logs', 36);

        $mismatches = DB::table('inventories as inventories')
            ->leftJoin('inventory_batches as batches', 'batches.inventory_id', '=', 'inventories.id')
            ->groupBy('inventories.id', 'inventories.quantity')
            ->havingRaw('inventories.quantity <> COALESCE(SUM(batches.quantity_remaining), 0)')
            ->count();
        $this->assertSame(0, $mismatches);

        $counts = collect(['organizations', 'campaigns', 'donations', 'distributions', 'inventory_batches', 'distribution_batch_allocations', 'stock_transfers', 'stock_transfer_items', 'stock_transfer_batch_allocations', 'system_settings', 'stock_counts', 'stock_count_items', 'audit_logs'])
            ->mapWithKeys(fn ($table) => [$table => DB::table($table)->count()]);

        $this->seed(ComprehensiveDemoSeeder::class);

        $counts->each(fn ($count, $table) => $this->assertSame($count, DB::table($table)->count(), "The {$table} table should be idempotent."));
    }
}
