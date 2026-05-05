<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Shop;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first shop or create one if it doesn't exist
        $shop = Shop::first() ?? Shop::create([
            'name' => 'متجر تجريبي',
            'owner_name' => 'صاحب المتجر',
            'activity_type' => 'متجر إلكتروني',
            'slug' => 'test-shop',
        ]);

        // Sample categories data
        $categories = [
            [
                'name' => 'الأجهزة الإلكترونية',
                'description' => 'أحدث الأجهزة الإلكترونية والتقنيات الحديثة',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'الملابس والأزياء',
                'description' => 'تشكيلة واسعة من الملابس والأزياء العصرية',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'المنزل والحديقة',
                'description' => 'كل ما تحتاجه لمنزل مريح وحديقة جميلة',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'الرياضة واللياقة',
                'description' => 'معدات رياضية وأدوات لياقة بدنية متنوعة',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'الكتب والمجلات',
                'description' => 'مكتبة شاملة من الكتب والمجلات في مختلف المجالات',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            // Check if category already exists
            $existingCategory = Category::where('name', $categoryData['name'])
                ->where('shop_id', $shop->id)
                ->first();

            if (!$existingCategory) {
                Category::create(array_merge($categoryData, ['shop_id' => $shop->id]));
            }
        }
    }
}
