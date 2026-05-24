<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\Inventory;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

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
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'password' => 'password',
                ]
            );
        }

        if (Warehouse::exists()) {
            return;
        }

        $warehouse1 = Warehouse::create([
            'warehouse_name' => 'المخزن المركزي',
            'location' => 'غزة — الرمال',
        ]);

        $warehouse2 = Warehouse::create([
            'warehouse_name' => 'مخزن الشمال',
            'location' => 'غزة — جباليا',
        ]);

        Inventory::create([
            'item_name' => 'أرز — كيس 5 كغ',
            'quantity' => 500,
            'warehouse_id' => $warehouse1->id,
        ]);

        Inventory::create([
            'item_name' => 'زيت طعام',
            'quantity' => 200,
            'expiry_date' => now()->addDays(20),
            'warehouse_id' => $warehouse1->id,
        ]);

        Inventory::create([
            'item_name' => 'معكرونة',
            'quantity' => 30,
            'expiry_date' => now()->addMonths(6),
            'warehouse_id' => $warehouse2->id,
        ]);

        Family::create([
            'family_name' => 'عائلة أحمد الخالدي',
            'members_count' => 6,
            'address' => 'حي الشجاعية',
            'special_needs' => 'أطفال رضع',
        ]);

        Family::create([
            'family_name' => 'عائلة سامي النجار',
            'members_count' => 4,
            'address' => 'حي التفاح',
        ]);
    }
}
