<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\Organization;
use App\Models\StockCount;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ComprehensiveDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $users = $this->seedUsers();
            $warehouses = $this->seedWarehouses();
            $families = $this->seedFamilies();
            $organizations = $this->seedOrganizations($users['manager']);
            $campaigns = $this->seedCampaigns($users, $organizations);
            $inventories = $this->seedInventories($warehouses);
            $this->seedDonations($users, $organizations, $campaigns, $warehouses, $inventories);
            $this->seedDistributions($users, $families, $campaigns, $inventories);
            $this->seedStockTransfers($users, $warehouses, $inventories);
            SystemSetting::saveAlertSettings(SystemSetting::ALERT_DEFAULTS, $users['manager']->id);
            $this->seedStockCounts($users, $warehouses);
        });

        Cache::forget('dashboard.stats');
        $this->command?->info('تمت إضافة البيانات التجريبية المترابطة إلى جميع جداول العمل بنجاح.');
    }

    /** @return array<string, User> */
    private function seedUsers(): array
    {
        $rows = [
            'manager' => ['name' => 'مدير النظام', 'email' => 'admin@aid.local', 'role' => 'Manager'],
            'storekeeper' => ['name' => 'أمين المخزن الرئيسي', 'email' => 'store@aid.local', 'role' => 'Storekeeper'],
            'distributor' => ['name' => 'الموزع الميداني', 'email' => 'dist@aid.local', 'role' => 'Distributor'],
            'coordinator' => ['name' => 'منسقة البرامج', 'email' => 'programs@aid.local', 'role' => 'Storekeeper'],
        ];

        return collect($rows)->mapWithKeys(function (array $row, string $key) {
            $user = User::firstOrCreate(['email' => $row['email']], [
                'name' => $row['name'],
                'role' => $row['role'],
                'password' => Hash::make('password'),
            ]);
            $user->update(['name' => $row['name'], 'role' => $row['role']]);

            return [$key => $user];
        })->all();
    }

    /** @return array<string, Warehouse> */
    private function seedWarehouses(): array
    {
        $rows = [
            'central' => ['warehouse_name' => 'المخزن المركزي', 'location' => 'غزة — الرمال'],
            'north' => ['warehouse_name' => 'مخزن الشمال', 'location' => 'جباليا'],
            'middle' => ['warehouse_name' => 'مخزن الوسط', 'location' => 'دير البلح'],
            'south' => ['warehouse_name' => 'مخزن الجنوب', 'location' => 'خان يونس'],
        ];

        return collect($rows)->mapWithKeys(fn (array $row, string $key) => [
            $key => Warehouse::firstOrCreate(['warehouse_name' => $row['warehouse_name']], $row),
        ])->all();
    }

    /** @return array<int, Family> */
    private function seedFamilies(): array
    {
        $rows = [
            ['family_name' => 'عائلة محمود أبو سالم', 'members_count' => 7, 'address' => 'جباليا', 'special_needs' => 'طفلان دون خمس سنوات'],
            ['family_name' => 'عائلة ريم النجار', 'members_count' => 5, 'address' => 'غزة — الشجاعية', 'special_needs' => 'كبير سن'],
            ['family_name' => 'عائلة أحمد الخالدي', 'members_count' => 6, 'address' => 'غزة — الزيتون', 'special_needs' => null],
            ['family_name' => 'عائلة فاطمة العطار', 'members_count' => 4, 'address' => 'دير البلح', 'special_needs' => 'حالة مرضية مزمنة'],
            ['family_name' => 'عائلة رائد إسماعيل', 'members_count' => 8, 'address' => 'النصيرات', 'special_needs' => 'إعاقة حركية'],
            ['family_name' => 'عائلة سمر جابر', 'members_count' => 5, 'address' => 'خان يونس', 'special_needs' => null],
            ['family_name' => 'عائلة نزار أبو سعيد', 'members_count' => 3, 'address' => 'رفح', 'special_needs' => 'أم حامل'],
            ['family_name' => 'عائلة ليلى المصري', 'members_count' => 6, 'address' => 'بيت لاهيا', 'special_needs' => null],
            ['family_name' => 'عائلة إبراهيم صالح', 'members_count' => 9, 'address' => 'المغازي', 'special_needs' => 'أطفال رضع'],
            ['family_name' => 'عائلة سلمى نصر', 'members_count' => 4, 'address' => 'البريج', 'special_needs' => null],
            ['family_name' => 'عائلة ياسر شحادة', 'members_count' => 7, 'address' => 'غزة — التفاح', 'special_needs' => 'كبيرا سن'],
            ['family_name' => 'عائلة مريم بدوي', 'members_count' => 5, 'address' => 'الزوايدة', 'special_needs' => null],
        ];

        return collect($rows)->map(function (array $row, int $index) {
            return Family::firstOrCreate(
                ['family_name' => $row['family_name'], 'address' => $row['address']],
                $row + ['qr_code' => sprintf('DEMO-FAM-%03d', $index + 1)]
            );
        })->all();
    }

    /** @return array<string, Organization> */
    private function seedOrganizations(User $manager): array
    {
        $rows = [
            'unicef' => ['name_ar' => 'منظمة الأمم المتحدة للطفولة', 'name_en' => 'UNICEF', 'type' => 'donor', 'country' => 'فلسطين', 'email' => 'partnerships@unicef-demo.org'],
            'wfp' => ['name_ar' => 'برنامج الأغذية العالمي', 'name_en' => 'World Food Programme', 'type' => 'donor', 'country' => 'فلسطين', 'email' => 'support@wfp-demo.org'],
            'crescent' => ['name_ar' => 'جمعية الهلال للإغاثة', 'name_en' => 'Relief Crescent Society', 'type' => 'partner', 'country' => 'فلسطين', 'email' => 'programs@crescent-demo.org'],
            'hope' => ['name_ar' => 'مؤسسة الأمل الدولية', 'name_en' => 'International Hope Foundation', 'type' => 'supporter', 'country' => 'الأردن', 'email' => 'grants@hope-demo.org'],
            'health' => ['name_ar' => 'مبادرة الصحة للجميع', 'name_en' => 'Health for All Initiative', 'type' => 'implementer', 'country' => 'فلسطين', 'email' => 'office@health-demo.org'],
            'supply' => ['name_ar' => 'شركة الإمداد الإنساني', 'name_en' => 'Humanitarian Supply Co.', 'type' => 'supplier', 'country' => 'مصر', 'email' => 'sales@supply-demo.org'],
        ];

        return collect($rows)->mapWithKeys(function (array $row, string $key) use ($manager) {
            $organization = Organization::firstOrCreate(['name_ar' => $row['name_ar']], $row + [
                'phone' => '+970 59 000 0000',
                'address' => 'المكتب الإقليمي',
                'is_active' => true,
                'created_by' => $manager->id,
            ]);
            $organization->contacts()->updateOrCreate(['is_primary' => true], [
                'name' => match ($key) {
                    'unicef' => 'سارة منصور', 'wfp' => 'خالد حماد', 'crescent' => 'نور أبو عودة',
                    'hope' => 'أحمد الكيلاني', 'health' => 'د. مريم نصار', default => 'محمد يوسف',
                },
                'job_title' => 'مسؤول البرامج والشراكات',
                'phone' => '+970 59 111 2233',
                'email' => $row['email'],
                'notes' => 'جهة الاتصال الرئيسية للبرامج والتقارير.',
            ]);
            $this->audit('organization.seeded', $organization, $manager, ['name' => $organization->name_ar]);

            return [$key => $organization];
        })->all();
    }

    /** @param  array<string, User>  $users
     * @param  array<string, Organization>  $organizations
     * @return array<string, Campaign>
     */
    private function seedCampaigns(array $users, array $organizations): array
    {
        $rows = [
            'food' => ['code' => 'CMP-DEMO-FOOD-2026', 'name' => 'حملة الأمن الغذائي', 'description' => 'توفير طرود غذائية متكاملة للعائلات الأكثر احتياجاً.', 'start_date' => now()->subMonths(2)->startOfMonth(), 'end_date' => now()->addMonths(2)->endOfMonth(), 'status' => 'active', 'target_families' => 350, 'budget' => 85000, 'currency' => 'USD', 'location' => 'محافظات غزة', 'manager_id' => $users['manager']->id, 'funders' => ['wfp', 'crescent']],
            'winter' => ['code' => 'CMP-DEMO-WINTER-2026', 'name' => 'حملة دفء الشتاء', 'description' => 'تجهيز البطانيات وملابس الشتاء ومواد التدفئة.', 'start_date' => now()->addMonth()->startOfMonth(), 'end_date' => now()->addMonths(5)->endOfMonth(), 'status' => 'planned', 'target_families' => 500, 'budget' => 120000, 'currency' => 'USD', 'location' => 'شمال ووسط غزة', 'manager_id' => $users['coordinator']->id, 'funders' => ['unicef', 'hope']],
            'hygiene' => ['code' => 'CMP-DEMO-HYGIENE-2026', 'name' => 'مشروع النظافة والصحة', 'description' => 'توزيع حقائب النظافة والمياه الآمنة ودعم التوعية الصحية.', 'start_date' => now()->subMonth()->startOfMonth(), 'end_date' => now()->addMonths(3)->endOfMonth(), 'status' => 'active', 'target_families' => 240, 'budget' => 60000, 'currency' => 'USD', 'location' => 'دير البلح وخان يونس', 'manager_id' => $users['coordinator']->id, 'funders' => ['unicef', 'health']],
            'completed' => ['code' => 'CMP-DEMO-RAMADAN-2026', 'name' => 'مبادرة رمضان التكافلية', 'description' => 'طرود غذائية ومساعدات نقدية خلال شهر رمضان.', 'start_date' => now()->subMonths(6)->startOfMonth(), 'end_date' => now()->subMonths(5)->endOfMonth(), 'status' => 'completed', 'target_families' => 180, 'budget' => 45000, 'currency' => 'USD', 'location' => 'محافظة غزة', 'manager_id' => $users['manager']->id, 'funders' => ['hope', 'crescent']],
        ];

        return collect($rows)->mapWithKeys(function (array $row, string $key) use ($users, $organizations) {
            $funders = $row['funders'];
            unset($row['funders']);
            $campaign = Campaign::withTrashed()->firstOrCreate(['code' => $row['code']], $row + ['created_by' => $users['manager']->id]);
            if ($campaign->trashed()) {
                $campaign->restore();
            }
            $campaign->organizations()->syncWithoutDetaching(collect($funders)->mapWithKeys(fn ($funder) => [
                $organizations[$funder]->id => ['role' => 'funder'],
            ])->all());
            $this->audit('campaign.seeded', $campaign, $users['manager'], ['code' => $campaign->code]);

            return [$key => $campaign];
        })->all();
    }

    /** @param  array<string, Warehouse>  $warehouses
     * @return array<string, Inventory>
     */
    private function seedInventories(array $warehouses): array
    {
        $rows = [
            'rice' => ['item_name' => 'أرز أبيض — كيس 10 كغ', 'warehouse' => 'central', 'expiry' => now()->addMonths(10)],
            'oil' => ['item_name' => 'زيت طعام — 1 لتر', 'warehouse' => 'central', 'expiry' => now()->addMonths(7)],
            'flour' => ['item_name' => 'طحين — كيس 25 كغ', 'warehouse' => 'middle', 'expiry' => now()->addMonths(4)],
            'water' => ['item_name' => 'مياه شرب — كرتونة', 'warehouse' => 'middle', 'expiry' => now()->addMonths(12)],
            'blanket' => ['item_name' => 'بطانية شتوية', 'warehouse' => 'north', 'expiry' => null],
            'hygiene' => ['item_name' => 'حقيبة نظافة شخصية', 'warehouse' => 'south', 'expiry' => now()->addMonths(18)],
            'diapers' => ['item_name' => 'حفاضات أطفال — عبوة', 'warehouse' => 'south', 'expiry' => now()->addMonths(20)],
            'milk' => ['item_name' => 'حليب أطفال — عبوة', 'warehouse' => 'north', 'expiry' => now()->addMonths(6)],
        ];

        return collect($rows)->mapWithKeys(function (array $row, string $key) use ($warehouses) {
            $inventory = Inventory::firstOrCreate([
                'item_name' => $row['item_name'],
                'warehouse_id' => $warehouses[$row['warehouse']]->id,
            ], ['quantity' => 0, 'expiry_date' => $row['expiry']]);

            return [$key => $inventory];
        })->all();
    }

    /** @param  array<string, User>  $users
     * @param  array<string, Organization>  $organizations
     * @param  array<string, Campaign>  $campaigns
     * @param  array<string, Warehouse>  $warehouses
     * @param  array<string, Inventory>  $inventories
     */
    private function seedDonations(array $users, array $organizations, array $campaigns, array $warehouses, array $inventories): void
    {
        $rows = [
            ['number' => 'DON-DEMO-001', 'organization' => 'wfp', 'campaign' => 'food', 'warehouse' => 'central', 'type' => 'in_kind', 'value' => 18000, 'days' => 38, 'items' => [['rice', 260, 45, 'FOOD-RICE-01'], ['oil', 220, 12, 'FOOD-OIL-01']]],
            ['number' => 'DON-DEMO-002', 'organization' => 'crescent', 'campaign' => 'food', 'warehouse' => 'middle', 'type' => 'in_kind', 'value' => 12500, 'days' => 28, 'items' => [['flour', 180, 38, 'FOOD-FLOUR-01'], ['water', 300, 8, 'FOOD-WATER-01']]],
            ['number' => 'DON-DEMO-003', 'organization' => 'unicef', 'campaign' => 'hygiene', 'warehouse' => 'south', 'type' => 'in_kind', 'value' => 15600, 'days' => 20, 'items' => [['hygiene', 240, 35, 'HYG-KIT-01'], ['diapers', 160, 22, 'HYG-DIAPERS-01']]],
            ['number' => 'DON-DEMO-004', 'organization' => 'health', 'campaign' => 'hygiene', 'warehouse' => 'north', 'type' => 'in_kind', 'value' => 7200, 'days' => 14, 'items' => [['milk', 180, 40, 'HEALTH-MILK-01']]],
            ['number' => 'DON-DEMO-005', 'organization' => 'hope', 'campaign' => 'winter', 'warehouse' => 'north', 'type' => 'in_kind', 'value' => 10800, 'days' => 5, 'items' => [['blanket', 180, 60, 'WINTER-BLANKET-01']], 'status' => 'draft'],
            ['number' => 'DON-DEMO-006', 'organization' => 'wfp', 'campaign' => 'food', 'warehouse' => null, 'type' => 'financial', 'value' => 50000, 'days' => 32, 'items' => []],
            ['number' => 'DON-DEMO-007', 'organization' => 'hope', 'campaign' => 'completed', 'warehouse' => null, 'type' => 'financial', 'value' => 25000, 'days' => 170, 'items' => []],
            ['number' => 'DON-DEMO-008', 'organization' => 'supply', 'campaign' => null, 'warehouse' => null, 'type' => 'service', 'value' => 6500, 'days' => 10, 'items' => []],
        ];

        foreach ($rows as $row) {
            $status = $row['status'] ?? 'received';
            $donation = Donation::withTrashed()->firstOrCreate(['donation_number' => $row['number']], [
                'organization_id' => $organizations[$row['organization']]->id,
                'campaign_id' => $row['campaign'] ? $campaigns[$row['campaign']]->id : null,
                'warehouse_id' => $row['warehouse'] ? $warehouses[$row['warehouse']]->id : null,
                'donation_type' => $row['type'],
                'donation_date' => now()->subDays($row['days'])->toDateString(),
                'status' => $status,
                'estimated_value' => $row['value'],
                'currency' => 'USD',
                'created_by' => $users['storekeeper']->id,
                'received_by' => $status === 'received' ? $users['storekeeper']->id : null,
                'received_at' => $status === 'received' ? now()->subDays($row['days'])->addHours(2) : null,
                'notes' => $status === 'received' ? 'تبرع تجريبي تم استلامه واعتماده.' : 'مسودة بانتظار مراجعة واعتماد الاستلام.',
            ]);
            if ($donation->trashed()) {
                $donation->restore();
            }

            foreach ($row['items'] as [$inventoryKey, $quantity, $unitValue, $batchNumber]) {
                $inventory = $inventories[$inventoryKey];
                $item = $donation->items()->firstOrCreate(['batch_number' => $batchNumber], [
                    'inventory_id' => $inventory->id,
                    'item_name' => $inventory->item_name,
                    'quantity' => $quantity,
                    'unit_value' => $unitValue,
                    'expiry_date' => $inventory->expiry_date,
                    'notes' => 'صنف ضمن بيانات العرض التجريبية.',
                ]);

                if ($status !== 'received') {
                    continue;
                }

                $batch = InventoryBatch::firstOrCreate([
                    'inventory_id' => $inventory->id,
                    'batch_number' => $batchNumber,
                ], [
                    'source_type' => Donation::class,
                    'source_id' => $donation->id,
                    'quantity_received' => $quantity,
                    'quantity_remaining' => $quantity,
                    'expiry_date' => $inventory->expiry_date,
                    'received_at' => $donation->received_at,
                    'status' => 'active',
                    'created_by' => $users['storekeeper']->id,
                    'notes' => "دفعة واردة من التبرع {$donation->donation_number}",
                ]);
                $item->update(['inventory_batch_id' => $batch->id]);

                if ($batch->wasRecentlyCreated) {
                    $inventory->increment('quantity', $quantity);
                    $this->stockMovement($inventory->fresh(), $users['storekeeper'], 'donation_received', $quantity, $donation, "استلام {$donation->donation_number}");
                }
            }

            $this->audit('donation.seeded', $donation, $users['storekeeper'], ['number' => $donation->donation_number, 'status' => $status]);
        }
    }

    /** @param  array<string, User>  $users
     * @param  array<int, Family>  $families
     * @param  array<string, Campaign>  $campaigns
     * @param  array<string, Inventory>  $inventories
     */
    private function seedDistributions(array $users, array $families, array $campaigns, array $inventories): void
    {
        $rows = [
            [0, 'rice', 2, 12, 'food'], [1, 'oil', 3, 11, 'food'], [2, 'flour', 2, 10, 'food'], [3, 'water', 4, 9, 'food'],
            [4, 'hygiene', 2, 8, 'hygiene'], [5, 'diapers', 3, 7, 'hygiene'], [6, 'milk', 2, 6, 'hygiene'], [7, 'rice', 3, 5, 'food'],
            [8, 'water', 4, 4, 'food'], [9, 'hygiene', 2, 3, 'hygiene'], [10, 'oil', 2, 2, 'food'], [11, 'flour', 3, 1, 'food'],
        ];

        foreach ($rows as [$familyIndex, $inventoryKey, $quantity, $days, $campaignKey]) {
            $family = $families[$familyIndex];
            $inventory = $inventories[$inventoryKey];
            $campaign = $campaigns[$campaignKey];
            $distribution = Distribution::firstOrCreate([
                'family_id' => $family->id,
                'campaign_id' => $campaign->id,
                'item_id' => $inventory->id,
            ], [
                'quantity_distributed' => $quantity,
                'distribution_date' => now()->subDays($days)->toDateString(),
                'user_id' => $users['distributor']->id,
            ]);

            if (! $distribution->batchAllocations()->exists()) {
                $batch = InventoryBatch::query()
                    ->where('inventory_id', $inventory->id)
                    ->where('status', 'active')
                    ->where('quantity_remaining', '>=', $quantity)
                    ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
                    ->orderBy('expiry_date')
                    ->firstOrFail();
                $distribution->batchAllocations()->create(['inventory_batch_id' => $batch->id, 'quantity' => $quantity]);
                $batch->decrement('quantity_remaining', $quantity);
                if ($batch->fresh()->quantity_remaining === 0) {
                    $batch->update(['status' => 'depleted']);
                }
                $inventory->decrement('quantity', $quantity);
                $this->stockMovement($inventory->fresh(), $users['distributor'], 'distribution', -$quantity, $distribution, "توزيع ضمن {$campaign->name}");
            }

            $this->audit('distribution.seeded', $distribution, $users['distributor'], ['quantity' => $quantity, 'campaign_id' => $campaign->id]);
        }
    }

    /** @param  array<string, User>  $users
     * @param  array<string, Warehouse>  $warehouses
     * @param  array<string, Inventory>  $inventories
     */
    private function seedStockTransfers(array $users, array $warehouses, array $inventories): void
    {
        $received = StockTransfer::firstOrCreate(['transfer_number' => 'TR-DEMO-001'], [
            'source_warehouse_id' => $warehouses['central']->id,
            'destination_warehouse_id' => $warehouses['north']->id,
            'status' => 'received',
            'transfer_date' => now()->subDays(7)->toDateString(),
            'expected_arrival_date' => now()->subDays(6)->toDateString(),
            'created_by' => $users['storekeeper']->id,
            'dispatched_by' => $users['storekeeper']->id,
            'received_by' => $users['coordinator']->id,
            'dispatched_at' => now()->subDays(7)->addHours(2),
            'received_at' => now()->subDays(6)->addHours(3),
            'notes' => 'تعزيز رصيد مخزن الشمال قبل جولة التوزيع الأسبوعية.',
            'receipt_notes' => 'تم استلام الكمية ومطابقتها مع أمر النقل.',
        ]);
        $receivedItem = $received->items()->firstOrCreate([
            'source_inventory_id' => $inventories['rice']->id,
        ], [
            'item_name' => $inventories['rice']->item_name,
            'quantity' => 12,
        ]);
        $receivedSourceBatch = InventoryBatch::query()
            ->where('inventory_id', $inventories['rice']->id)
            ->where('status', 'active')
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date')
            ->firstOrFail();
        $receivedAllocation = $receivedItem->batchAllocations()->firstOrCreate([
            'source_batch_id' => $receivedSourceBatch->id,
        ], [
            'quantity' => 12,
            'batch_number' => $receivedSourceBatch->batch_number,
            'expiry_date' => $receivedSourceBatch->expiry_date,
        ]);
        $destinationInventory = Inventory::firstOrCreate([
            'warehouse_id' => $warehouses['north']->id,
            'item_name' => $inventories['rice']->item_name,
        ], [
            'quantity' => 0,
            'expiry_date' => $receivedSourceBatch->expiry_date,
        ]);
        $receivedItem->update(['destination_inventory_id' => $destinationInventory->id]);

        if ($receivedAllocation->wasRecentlyCreated) {
            $receivedSourceBatch->decrement('quantity_remaining', 12);
            if ($receivedSourceBatch->fresh()->quantity_remaining === 0) {
                $receivedSourceBatch->update(['status' => 'depleted']);
            }
            $inventories['rice']->decrement('quantity', 12);
            $destinationBatch = InventoryBatch::firstOrCreate([
                'inventory_id' => $destinationInventory->id,
                'batch_number' => 'TR-DEMO-001-RICE',
            ], [
                'source_type' => StockTransfer::class,
                'source_id' => $received->id,
                'quantity_received' => 12,
                'quantity_remaining' => 12,
                'expiry_date' => $receivedSourceBatch->expiry_date,
                'received_at' => $received->received_at,
                'status' => 'active',
                'created_by' => $users['coordinator']->id,
                'notes' => 'دفعة واردة من أمر نقل تجريبي مكتمل.',
            ]);
            if ($destinationBatch->wasRecentlyCreated) {
                $destinationInventory->increment('quantity', 12);
            }
            $this->stockMovement($inventories['rice']->fresh(), $users['storekeeper'], 'stock_transfer_out', -12, $received, 'نقل تجريبي صادر إلى مخزن الشمال');
            $this->stockMovement($destinationInventory->fresh(), $users['coordinator'], 'stock_transfer_in', 12, $received, 'استلام نقل تجريبي من المخزن المركزي');
        }
        $this->audit('stock_transfer.seeded', $received, $users['storekeeper'], ['number' => $received->transfer_number, 'status' => $received->status]);

        $inTransit = StockTransfer::firstOrCreate(['transfer_number' => 'TR-DEMO-002'], [
            'source_warehouse_id' => $warehouses['middle']->id,
            'destination_warehouse_id' => $warehouses['south']->id,
            'status' => 'in_transit',
            'transfer_date' => now()->subDay()->toDateString(),
            'expected_arrival_date' => now()->toDateString(),
            'created_by' => $users['storekeeper']->id,
            'dispatched_by' => $users['storekeeper']->id,
            'dispatched_at' => now()->subDay()->addHours(3),
            'notes' => 'شحنة طحين متجهة إلى مخزن الجنوب.',
        ]);
        $inTransitItem = $inTransit->items()->firstOrCreate([
            'source_inventory_id' => $inventories['flour']->id,
        ], [
            'item_name' => $inventories['flour']->item_name,
            'quantity' => 8,
        ]);
        $transitSourceBatch = InventoryBatch::query()
            ->where('inventory_id', $inventories['flour']->id)
            ->where('status', 'active')
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date')
            ->firstOrFail();
        $transitAllocation = $inTransitItem->batchAllocations()->firstOrCreate([
            'source_batch_id' => $transitSourceBatch->id,
        ], [
            'quantity' => 8,
            'batch_number' => $transitSourceBatch->batch_number,
            'expiry_date' => $transitSourceBatch->expiry_date,
        ]);
        if ($transitAllocation->wasRecentlyCreated) {
            $transitSourceBatch->decrement('quantity_remaining', 8);
            if ($transitSourceBatch->fresh()->quantity_remaining === 0) {
                $transitSourceBatch->update(['status' => 'depleted']);
            }
            $inventories['flour']->decrement('quantity', 8);
            $this->stockMovement($inventories['flour']->fresh(), $users['storekeeper'], 'stock_transfer_out', -8, $inTransit, 'شحنة تجريبية قيد النقل إلى مخزن الجنوب');
        }
        $this->audit('stock_transfer.seeded', $inTransit, $users['storekeeper'], ['number' => $inTransit->transfer_number, 'status' => $inTransit->status]);

        $draft = StockTransfer::firstOrCreate(['transfer_number' => 'TR-DEMO-003'], [
            'source_warehouse_id' => $warehouses['south']->id,
            'destination_warehouse_id' => $warehouses['central']->id,
            'status' => 'draft',
            'transfer_date' => now()->toDateString(),
            'expected_arrival_date' => now()->addDay()->toDateString(),
            'created_by' => $users['coordinator']->id,
            'notes' => 'مسودة نقل حقائب نظافة بانتظار المراجعة والإرسال.',
        ]);
        $draft->items()->firstOrCreate([
            'source_inventory_id' => $inventories['hygiene']->id,
        ], [
            'item_name' => $inventories['hygiene']->item_name,
            'quantity' => 6,
        ]);
        $this->audit('stock_transfer.seeded', $draft, $users['coordinator'], ['number' => $draft->transfer_number, 'status' => $draft->status]);
    }

    /** @param  array<string, User>  $users
     * @param  array<string, Warehouse>  $warehouses
     */
    private function seedStockCounts(array $users, array $warehouses): void
    {
        $rows = [
            ['number' => 'SC-DEMO-001', 'warehouse' => 'central', 'status' => 'approved', 'days' => 18, 'difference' => 0, 'notes' => 'جرد دوري معتمد دون فروقات.'],
            ['number' => 'SC-DEMO-002', 'warehouse' => 'north', 'status' => 'submitted', 'days' => 1, 'difference' => -1, 'notes' => 'جلسة أرسلت للمدير وتنتظر الاعتماد.'],
            ['number' => 'SC-DEMO-003', 'warehouse' => 'middle', 'status' => 'draft', 'days' => 0, 'difference' => null, 'notes' => 'مسودة جرد قيد إدخال الكميات الفعلية.'],
        ];

        foreach ($rows as $row) {
            $count = StockCount::firstOrCreate(['count_number' => $row['number']], [
                'warehouse_id' => $warehouses[$row['warehouse']]->id,
                'status' => $row['status'],
                'counted_at' => now()->subDays($row['days'])->toDateString(),
                'created_by' => $users['storekeeper']->id,
                'submitted_by' => $row['status'] !== 'draft' ? $users['storekeeper']->id : null,
                'reviewed_by' => $row['status'] === 'approved' ? $users['manager']->id : null,
                'submitted_at' => $row['status'] !== 'draft' ? now()->subDays($row['days'])->addHours(2) : null,
                'reviewed_at' => $row['status'] === 'approved' ? now()->subDays($row['days'])->addHours(4) : null,
                'notes' => $row['notes'],
                'review_notes' => $row['status'] === 'approved' ? 'تمت المطابقة واعتماد محضر الجرد.' : null,
            ]);

            $inventories = $warehouses[$row['warehouse']]->inventories()->orderBy('item_name')->get();
            foreach ($inventories as $index => $inventory) {
                $difference = $row['difference'] !== null && $index === 0 ? $row['difference'] : ($row['difference'] === null ? null : 0);
                $actual = $difference === null ? null : max(0, $inventory->quantity + $difference);
                $actualDifference = $actual === null ? null : $actual - $inventory->quantity;

                $count->items()->updateOrCreate(['inventory_id' => $inventory->id], [
                    'item_name' => $inventory->item_name,
                    'system_quantity' => $inventory->quantity,
                    'actual_quantity' => $actual,
                    'difference' => $actualDifference,
                    'reason' => $actualDifference ? 'فرق تجريبي بانتظار مراجعة المدير.' : null,
                ]);
            }

            $this->audit('stock_count.seeded', $count, $users['storekeeper'], [
                'number' => $count->count_number,
                'status' => $count->status,
            ]);
        }
    }

    private function stockMovement(Inventory $inventory, User $user, string $type, int $change, object $reference, string $note): void
    {
        StockMovement::firstOrCreate([
            'type' => $type,
            'reference_type' => $reference::class,
            'reference_id' => $reference->id,
            'inventory_id' => $inventory->id,
        ], [
            'user_id' => $user->id,
            'quantity_change' => $change,
            'balance_after' => $inventory->quantity,
            'note' => $note,
        ]);
    }

    private function audit(string $event, object $subject, User $user, array $properties): void
    {
        AuditLog::firstOrCreate([
            'event' => $event,
            'subject_type' => $subject::class,
            'subject_id' => $subject->id,
        ], [
            'user_id' => $user->id,
            'properties' => $properties,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'ComprehensiveDemoSeeder',
        ]);

        DB::table('activity_logs')->updateOrInsert([
            'action' => $event,
            'subject_type' => $subject::class,
            'subject_id' => $subject->id,
        ], [
            'user_id' => $user->id,
            'description' => 'تم إنشاء سجل تجريبي مترابط للعرض والتدريب.',
            'properties' => json_encode($properties, JSON_UNESCAPED_UNICODE),
            'ip_address' => '127.0.0.1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
