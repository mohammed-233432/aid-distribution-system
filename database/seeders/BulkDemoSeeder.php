<?php

namespace Database\Seeders;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BulkDemoSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->value('id');

        if (! $userId) {
            $this->command?->error('لا يوجد مستخدمون. شغّل: php artisan db:seed');

            return;
        }

        $this->command?->info('جاري إنشاء بيانات تجريبية (~1000 سجل)...');

        $warehouseIds = $this->seedWarehouses();
        $familyIds = $this->seedFamilies(400);
        $inventoryIds = $this->seedInventories($warehouseIds, 400);
        $this->seedDistributions($familyIds, $inventoryIds, $userId, 250);

        Cache::forget('dashboard.stats');

        $this->command?->info('تم: '.Warehouse::count().' مخزن، '.Family::count().' عائلة، '.Inventory::count().' صنف، '.Distribution::count().' توزيع.');
    }

    /** @return array<int> */
    private function seedWarehouses(): array
    {
        $areas = ['الرمال', 'الشجاعية', 'التفاح', 'جباليا', 'بيت حانون', 'خان يونس', 'رفح', 'دير البلح'];
        $existing = Warehouse::pluck('id')->all();
        $target = max(0, 10 - count($existing));
        $rows = [];

        for ($i = 0; $i < $target; $i++) {
            $rows[] = [
                'warehouse_name' => 'مخزن '.$areas[$i % count($areas)],
                'location' => 'غزة — '.$areas[$i % count($areas)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($rows !== []) {
            Warehouse::insert($rows);
        }

        return Warehouse::pluck('id')->all();
    }

    /** @return array<int> */
    private function seedFamilies(int $count): array
    {
        $names = ['الخالدي', 'النجار', 'العمري', 'حمدان', 'الشريف', 'المصري', 'البرغوثي', 'ياسين', 'قطوسة', 'الهريمي'];
        $areas = ['حي الشجاعية', 'حي التفاح', 'حي الرمال', 'حي الدرج', 'مخيم الشاطئ', 'بيت لاهيا', 'خان يونس'];
        $needs = [null, null, null, 'أطفال رضع', 'مرضى', 'كبار سن', 'إعاقة'];

        $existing = Family::count();
        $toCreate = max(0, $count - $existing);

        if ($toCreate === 0) {
            return Family::limit($count)->pluck('id')->all();
        }

        $batch = [];
        $now = now();

        for ($i = 0; $i < $toCreate; $i++) {
            $n = $names[array_rand($names)];
            $batch[] = [
                'family_name' => 'عائلة '.fake()->firstName().' '.$n,
                'members_count' => random_int(2, 12),
                'address' => $areas[array_rand($areas)],
                'special_needs' => $needs[array_rand($needs)],
                'qr_code' => 'FAM-'.strtoupper(Str::random(8)),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= 100) {
                Family::insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            Family::insert($batch);
        }

        return Family::latest('id')->limit($count)->pluck('id')->all();
    }

    /** @param  array<int>  $warehouseIds
     * @return array<int>
     */
    private function seedInventories(array $warehouseIds, int $count): array
    {
        $items = [
            'أرز 5 كغ', 'زيت طعام 1ل', 'معكرونة', 'طحين', 'سكر', 'عدس', 'حمص', 'فول',
            'شاي', 'حليب مجفف', 'بسكيت', 'تونة', 'فاصوليا', 'زيت زيتون', 'مربى',
            'صابون', 'شامبو', 'حفاضات', 'مناديل', 'بطانية',
        ];

        $existing = Inventory::count();
        $toCreate = max(0, $count - $existing);

        if ($toCreate === 0) {
            return Inventory::where('quantity', '>', 0)->limit($count)->pluck('id')->all();
        }

        $batch = [];
        $now = now();

        for ($i = 0; $i < $toCreate; $i++) {
            $expiry = random_int(0, 3) === 0
                ? now()->addDays(random_int(5, 180))->format('Y-m-d')
                : null;

            $batch[] = [
                'item_name' => $items[array_rand($items)].' #'.($existing + $i + 1),
                'quantity' => random_int(20, 800),
                'expiry_date' => $expiry,
                'warehouse_id' => $warehouseIds[array_rand($warehouseIds)],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= 100) {
                Inventory::insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            Inventory::insert($batch);
        }

        return Inventory::where('quantity', '>', 10)->inRandomOrder()->limit(min($count, 350))->pluck('id')->all();
    }

    /** @param  array<int>  $familyIds
     * @param  array<int>  $inventoryIds
     */
    private function seedDistributions(array $familyIds, array $inventoryIds, int $userId, int $count): void
    {
        if ($familyIds === [] || $inventoryIds === []) {
            return;
        }

        $existing = Distribution::count();
        $toCreate = max(0, $count - $existing);

        $batch = [];
        $now = now();

        for ($i = 0; $i < $toCreate; $i++) {
            $batch[] = [
                'family_id' => $familyIds[array_rand($familyIds)],
                'item_id' => $inventoryIds[array_rand($inventoryIds)],
                'quantity_distributed' => random_int(1, 5),
                'distribution_date' => now()->subDays(random_int(0, 180))->format('Y-m-d'),
                'user_id' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= 100) {
                Distribution::insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            Distribution::insert($batch);
        }
    }
}
