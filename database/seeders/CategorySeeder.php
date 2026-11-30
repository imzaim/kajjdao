<?php

namespace Database\Seeders;
use App\Models\Category;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['name' => 'ডেলিভারি ও কেনাকাটা', 'slug' => 'delivery-shopping', 'emoji' => '🛵', 'sort_order' => 1],
            ['name' => 'ডকুমেন্ট ও অফিসিয়াল কাজ', 'slug' => 'documents-official', 'emoji' => '📄', 'sort_order' => 2],
            ['name' => 'প্রবাসী সেবা', 'slug' => 'probashi', 'emoji' => '✈️', 'sort_order' => 3],
            ['name' => 'বাসা ও স্থান সংক্রান্ত সহায়তা', 'slug' => 'home-place', 'emoji' => '🔑', 'sort_order' => 4],
            ['name' => 'নির্মাণ ও টেকনিক্যাল সেবা', 'slug' => 'construction-technical', 'emoji' => '🔧', 'sort_order' => 5],
            ['name' => 'অন্যান্য', 'slug' => 'others', 'emoji' => '✨', 'sort_order' => 6],
        ];

        foreach ($rows as $row) {
            Category::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
