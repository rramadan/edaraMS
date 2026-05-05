<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Shop;
use App\Models\Inventory;
use App\Models\User;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test user if not exists
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'phone' => '1234567890',
                'role_id' => 1,
            ]
        );

        // Create test shops
        $shops = [
            [
                'name' => 'متجر الإلكترونيات',
                'slug' => 'electronics-store',
                'activity_type' => 'إلكترونيات',
                'address' => 'الرياض، المملكة العربية السعودية',
                'phone' => '0112345678',
                'email' => 'electronics@example.com',
                'user_id' => $user->id,
                'logo' => null,
                'is_active' => true,
            ],
            [
                'name' => 'متجر الملابس',
                'slug' => 'clothing-store',
                'activity_type' => 'ملابس',
                'address' => 'جدة، المملكة العربية السعودية',
                'phone' => '0123456789',
                'email' => 'clothing@example.com',
                'user_id' => $user->id,
                'logo' => null,
                'is_active' => true,
            ],
            [
                'name' => 'متجر تجريبي',
                'owner_name' => 'مالك تجريبي',
                'slug' => 'store-1',
                'activity_type' => 'تجارة عامة',
                'address' => 'الرياض، المملكة العربية السعودية',
                'phone' => '0134567890',
                'email' => 'store1@example.com',
                'user_id' => $user->id,
                'logo' => null,
                'is_active' => true,
            ],
        ];

        foreach ($shops as $shopData) {
            $shop = Shop::create($shopData);

            // Create test inventories for each shop
            $inventories = [
                [
                    'product_name' => 'هاتف ذكي سامسونج',
                    'description' => 'هاتف ذكي سامسونج جالاكسي S23 مع كاميرا عالية الجودة',
                    'category' => 'هواتف',
                    'unit' => 'قطعة',
                    'purchase_price' => 2500.00,
                    'selling_price' => 3200.00,
                    'quantity' => 50,
                    'low_stock_alert' => 5,
                    'barcode' => '1234567890123',
                    'image' => null,
                    'is_shared' => false,
                    'is_active' => true,
                    'is_online' => true,
                ],
                [
                    'product_name' => 'لابتوب ديل',
                    'description' => 'لابتوب ديل إكسبيريانس مع معالج i7 وذاكرة 16GB',
                    'category' => 'لابتوبات',
                    'unit' => 'قطعة',
                    'purchase_price' => 5000.00,
                    'selling_price' => 6500.00,
                    'quantity' => 25,
                    'low_stock_alert' => 3,
                    'barcode' => '1234567890124',
                    'image' => null,
                    'is_shared' => false,
                    'is_active' => true,
                    'is_online' => true,
                ],
                [
                    'product_name' => 'قميص قطني',
                    'description' => 'قميص قطني مريح للرجال بألوان متعددة',
                    'category' => 'ملابس رجالية',
                    'unit' => 'قطعة',
                    'purchase_price' => 50.00,
                    'selling_price' => 120.00,
                    'quantity' => 100,
                    'low_stock_alert' => 10,
                    'barcode' => '1234567890125',
                    'image' => null,
                    'is_shared' => false,
                    'is_active' => true,
                    'is_online' => true,
                ],
                [
                    'product_name' => 'فستان صيفي',
                    'description' => 'فستان صيفي أنيق للنساء بتصميم عصري',
                    'category' => 'ملابس نسائية',
                    'unit' => 'قطعة',
                    'purchase_price' => 80.00,
                    'selling_price' => 200.00,
                    'quantity' => 75,
                    'low_stock_alert' => 8,
                    'barcode' => '1234567890126',
                    'image' => null,
                    'is_shared' => false,
                    'is_active' => true,
                    'is_online' => true,
                ],
            ];

            foreach ($inventories as $inventoryData) {
                $inventoryData['shop_id'] = $shop->id;
                $inventoryData['branch_id'] = null; // No branch for online store
                Inventory::create($inventoryData);
            }
        }
    }
}
