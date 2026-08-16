<?php

namespace Database\Seeders;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['email' => 'admin@aid.local', 'name' => 'مدير النظام', 'role' => 'Manager'],
            ['email' => 'store@aid.local', 'name' => 'أمين المخزن', 'role' => 'Storekeeper'],
            ['email' => 'dist@aid.local', 'name' => 'موزّع ميداني', 'role' => 'Distributor'],
        ];

        foreach ($defaults as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'password' => Hash::make('password'),
                ]
            );

            $user->fill([
                'name' => $data['name'],
                'role' => $data['role'],
            ])->save();
        }

        $warehouses = [
            ['warehouse_name' => 'المخزن المركزي', 'location' => 'غزة — الرمال'],
            ['warehouse_name' => 'مخزن الشمال', 'location' => 'غزة — جباليا'],
            ['warehouse_name' => 'مخزن الجنوب', 'location' => 'خانيونس — المدينة'],
            ['warehouse_name' => 'مخزن الوسط', 'location' => 'دير البلح — السوق'],
            ['warehouse_name' => 'مخزن غزة القديم', 'location' => 'غزة — المدينة القديمة'],
        ];

        foreach ($warehouses as $data) {
            Warehouse::firstOrCreate(['warehouse_name' => $data['warehouse_name']], $data);
        }

        $inventoryItems = [
            ['item_name' => 'أرز — كيس 5 كغ', 'quantity' => 500, 'expiry_date' => now()->addDays(120)],
            ['item_name' => 'زيت طعام', 'quantity' => 200, 'expiry_date' => now()->addDays(60)],
            ['item_name' => 'معكرونة', 'quantity' => 300, 'expiry_date' => now()->addMonths(6)],
            ['item_name' => 'سكر', 'quantity' => 180, 'expiry_date' => now()->addMonths(9)],
            ['item_name' => 'حبوب شاي', 'quantity' => 120, 'expiry_date' => now()->addMonths(12)],
            ['item_name' => 'صابون غسيل', 'quantity' => 90, 'expiry_date' => now()->addYears(1)],
            ['item_name' => 'معجون أسنان', 'quantity' => 110, 'expiry_date' => now()->addYears(1)],
            ['item_name' => 'أغذية أطفال', 'quantity' => 60, 'expiry_date' => now()->addMonths(4)],
            ['item_name' => 'بسكويت', 'quantity' => 220, 'expiry_date' => now()->addMonths(5)],
            ['item_name' => 'رز أبيض — كيس 10 كغ', 'quantity' => 70, 'expiry_date' => now()->addMonths(8)],
        ];

        $warehouseIds = Warehouse::pluck('id')->toArray();

        foreach ($inventoryItems as $item) {
            Inventory::firstOrCreate(
                ['item_name' => $item['item_name']],
                [
                    'quantity' => $item['quantity'],
                    'expiry_date' => $item['expiry_date'],
                    'warehouse_id' => $warehouseIds[array_rand($warehouseIds)],
                ]
            );
        }

        $families = [
            ['family_name' => 'عائلة أحمد الخالدي', 'members_count' => 6, 'address' => 'حي الشجاعية', 'special_needs' => 'أطفال رضع'],
            ['family_name' => 'عائلة سامي النجار', 'members_count' => 4, 'address' => 'حي التفاح'],
            ['family_name' => 'عائلة ريم أبو عودة', 'members_count' => 5, 'address' => 'حي الزيتون', 'special_needs' => 'كبار سن'],
            ['family_name' => 'عائلة محمد الكردي', 'members_count' => 7, 'address' => 'حي الرمال', 'special_needs' => 'حامل'],
            ['family_name' => 'عائلة فاطمة العطار', 'members_count' => 3, 'address' => 'حي تل الهوى'],
            ['family_name' => 'عائلة سمر جابر', 'members_count' => 8, 'address' => 'حي الشجاعية', 'special_needs' => 'معاق جسدي'],
            ['family_name' => 'عائلة نزار أبو سعيد', 'members_count' => 5, 'address' => 'حي التفاح'],
            ['family_name' => 'عائلة ليلى المصري', 'members_count' => 4, 'address' => 'حي جباليا'],
            ['family_name' => 'عائلة هاني النجار', 'members_count' => 6, 'address' => 'حي المغازي'],
            ['family_name' => 'عائلة علي الخطيب', 'members_count' => 2, 'address' => 'حي الزيتون'],
            ['family_name' => 'عائلة خالد العيساوي', 'members_count' => 9, 'address' => 'حي الشجاعية'],
            ['family_name' => 'عائلة سميرة حماد', 'members_count' => 4, 'address' => 'حي التفاح'],
            ['family_name' => 'عائلة محمود أبو زيد', 'members_count' => 5, 'address' => 'حي جباليا'],
            ['family_name' => 'عائلة رنا حسن', 'members_count' => 3, 'address' => 'حي الرمال'],
            ['family_name' => 'عائلة إبراهيم صالح', 'members_count' => 6, 'address' => 'حي تل الهوى'],
            ['family_name' => 'عائلة سلمى نصر', 'members_count' => 4, 'address' => 'حي المغازي'],
            ['family_name' => 'عائلة ياسر شحادة', 'members_count' => 7, 'address' => 'حي الشجاعية'],
            ['family_name' => 'عائلة نهى العطار', 'members_count' => 5, 'address' => 'حي التفاح'],
            ['family_name' => 'عائلة رائد إسماعيل', 'members_count' => 8, 'address' => 'حي جباليا'],
            ['family_name' => 'عائلة مريم بدوي', 'members_count' => 4, 'address' => 'حي الرمال'],
        ];

        foreach ($families as $data) {
            Family::firstOrCreate(
                ['family_name' => $data['family_name'], 'address' => $data['address']],
                $data
            );
        }

        $storekeeper = User::where('role', 'Storekeeper')->first();
        $items = Inventory::get();
        $familyRecords = Family::get();

        if ($storekeeper && $items->count() > 0 && $familyRecords->count() > 0) {
            $distributionTargets = [];
            $days = [1, 2, 3, 4, 5, 7, 9, 11, 13, 15, 17, 18, 20, 22, 24, 26, 28, 30];

            foreach ($familyRecords as $index => $family) {
                $item = $items->random();
                $quantity = min(8, max(1, (int) floor($family->members_count / 2)));
                $distributionTargets[] = [
                    'family_id' => $family->id,
                    'item_id' => $item->id,
                    'quantity_distributed' => $quantity,
                    'distribution_date' => now()->subDays($days[$index % count($days)])->toDateString(),
                    'user_id' => $storekeeper->id,
                    'created_at' => now()->subDays($days[$index % count($days)]),
                    'updated_at' => now()->subDays($days[$index % count($days)]),
                ];
            }

            foreach ($distributionTargets as $target) {
                Distribution::firstOrCreate([
                    'family_id' => $target['family_id'],
                    'item_id' => $target['item_id'],
                    'distribution_date' => $target['distribution_date'],
                ], $target);
            }
        }

        $this->call(ComprehensiveDemoSeeder::class);

    }
}
