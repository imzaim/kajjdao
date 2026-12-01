<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Category;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            // ক. ডেলিভারি ও কেনাকাটা
            ['category_slug' => 'delivery-shopping', 'name' => 'প্রোডাক্ট ডেলিভারি', 'slug' => 'product-delivery', 'emoji' => '🛍️', 'base_charge' => 100, 'unit' => 'প্রতি কাজ', 'sort_order' => 1],
            ['category_slug' => 'delivery-shopping', 'name' => 'ডকুমেন্ট ডেলিভারি', 'slug' => 'document-delivery', 'emoji' => '📄', 'base_charge' => 80, 'unit' => 'প্রতি কাজ', 'sort_order' => 2],
            ['category_slug' => 'delivery-shopping', 'name' => 'মেডিসিন ডেলিভারি', 'slug' => 'medicine-delivery', 'emoji' => '💊', 'base_charge' => 90, 'unit' => 'প্রতি কাজ', 'sort_order' => 3],
            ['category_slug' => 'delivery-shopping', 'name' => 'ফুড ডেলিভারি', 'slug' => 'food-delivery', 'emoji' => '🍱', 'base_charge' => 80, 'unit' => 'প্রতি কাজ', 'sort_order' => 4],
            ['category_slug' => 'delivery-shopping', 'name' => 'বই কেনা ও ডেলিভারি', 'slug' => 'book-delivery', 'emoji' => '📚', 'base_charge' => 120, 'unit' => 'প্রতি কাজ', 'sort_order' => 5],
            ['category_slug' => 'delivery-shopping', 'name' => 'ভুলে ফেলে যাওয়া জিনিস ফেরত', 'slug' => 'forgotten-item-return', 'emoji' => '🎒', 'base_charge' => 100, 'unit' => 'প্রতি কাজ', 'sort_order' => 6],
            ['category_slug' => 'delivery-shopping', 'name' => 'যাত্রাপথে খাবার সরবরাহ', 'slug' => 'food-on-route', 'emoji' => '🚉', 'base_charge' => 120, 'unit' => 'প্রতি স্টপেজ', 'sort_order' => 7],

            // খ. ডকুমেন্ট ও অফিসিয়াল কাজ
            ['category_slug' => 'documents-official', 'name' => 'সার্টিফিকেট উত্তোলন', 'slug' => 'certificate-collection', 'emoji' => '🎓', 'base_charge' => 250, 'unit' => 'প্রতি কাজ', 'sort_order' => 1],
            ['category_slug' => 'documents-official', 'name' => 'জন্ম নিবন্ধন', 'slug' => 'birth-registration', 'emoji' => '👶', 'base_charge' => 450, 'unit' => 'প্রতি কাজ', 'sort_order' => 2],
            ['category_slug' => 'documents-official', 'name' => 'সরকারি/বেসরকারি অফিসে তথ্য সংগ্রহ', 'slug' => 'office-info-collection', 'emoji' => '🏢', 'base_charge' => 200, 'unit' => 'প্রতি ভিজিট', 'sort_order' => 3],
            ['category_slug' => 'documents-official', 'name' => 'শিক্ষাপ্রতিষ্ঠান থেকে সার্টিফিকেট ও মার্কশিট', 'slug' => 'academic-certificate', 'emoji' => '📝', 'base_charge' => 300, 'unit' => 'প্রতি কাজ', 'sort_order' => 4],

            // গ. প্রবাসী সেবা
            ['category_slug' => 'probashi', 'name' => 'প্রবাসীদের পক্ষে পরিবার সংক্রান্ত ও ডকুমেন্টেশন কাজ', 'slug' => 'probashi-family-docs', 'emoji' => '🏠', 'base_charge' => 500, 'unit' => 'মাসিক প্যাকেজ', 'sort_order' => 1],
            ['category_slug' => 'probashi', 'name' => 'নির্মাণ বা সম্পত্তির তদারকি ও আপডেট', 'slug' => 'construction-supervision', 'emoji' => '🏗️', 'base_charge' => 1500, 'unit' => 'সাপ্তাহিক', 'sort_order' => 2],

            // ঘ. বাসা ও স্থান সংক্রান্ত সহায়তা
            ['category_slug' => 'home-place', 'name' => 'টু-লেট সার্চিং', 'slug' => 'tolet-search', 'emoji' => '🔑', 'base_charge' => 250, 'unit' => 'প্রতি এলাকা', 'sort_order' => 1],
            ['category_slug' => 'home-place', 'name' => 'অফিস/বাসা শিফটিং', 'slug' => 'shifting', 'emoji' => '📦', 'base_charge' => 800, 'unit' => 'প্রতি শিফট', 'sort_order' => 2],
            ['category_slug' => 'home-place', 'name' => 'ক্লিনিং সলিউশন', 'slug' => 'cleaning', 'emoji' => '🧹', 'base_charge' => 400, 'unit' => 'প্রতি সেবা', 'sort_order' => 3],
            ['category_slug' => 'home-place', 'name' => 'ট্যুর গাইড', 'slug' => 'tour-guide', 'emoji' => '🧭', 'base_charge' => 600, 'unit' => 'প্রতি দিন', 'sort_order' => 4],

            // ঙ. নির্মাণ ও টেকনিক্যাল সেবা
            ['category_slug' => 'construction-technical', 'name' => 'রাজমিস্ত্রি, প্লাম্বিং, ইলেকট্রিক, পেইন্টিং', 'slug' => 'trades-skilled', 'emoji' => '🔧', 'base_charge' => 600, 'unit' => 'প্রতি দিন', 'sort_order' => 1],
            ['category_slug' => 'construction-technical', 'name' => 'সয়েল টেস্ট ও ডিজাইন', 'slug' => 'soil-test-design', 'emoji' => '📐', 'base_charge' => 2500, 'unit' => 'প্রতি প্রকল্প', 'sort_order' => 2],
            ['category_slug' => 'construction-technical', 'name' => 'সিসিটিভি ইনস্টলেশন', 'slug' => 'cctv-installation', 'emoji' => '📹', 'base_charge' => 800, 'unit' => 'প্রতি সেটআপ', 'sort_order' => 3],
            ['category_slug' => 'construction-technical', 'name' => 'নির্মাণ কাজের তদারকি', 'slug' => 'construction-monitoring', 'emoji' => '👷', 'base_charge' => 1200, 'unit' => 'সাপ্তাহিক', 'sort_order' => 4],

            // চ. অন্যান্য
            ['category_slug' => 'others', 'name' => 'ভলান্টিয়ার অন ডিমান্ড', 'slug' => 'volunteer-on-demand', 'emoji' => '🤝', 'base_charge' => 200, 'unit' => 'প্রতি দিন', 'sort_order' => 1],
            ['category_slug' => 'others', 'name' => 'ওয়েবসাইট ডিজাইন', 'slug' => 'website-design', 'emoji' => '💻', 'base_charge' => 5000, 'unit' => 'প্রতি প্রকল্প', 'sort_order' => 2],
            ['category_slug' => 'others', 'name' => 'এনি ওয়ার্ক', 'slug' => 'any-work', 'emoji' => '✨', 'base_charge' => 150, 'unit' => 'কোটেশন', 'sort_order' => 3],
        ];

        foreach ($rows as $row) {
            $categorySlug = $row['category_slug'];
            unset($row['category_slug']);  // ← এই লাইনটি যোগ করুন

            $category = Category::where('slug', $categorySlug)->first();
            if (!$category) {
                $this->command->warn("Category not found: {$categorySlug}");
                continue;
            }

            Service::updateOrCreate(
                ['slug' => $row['slug']],
                array_merge($row, ['category_id' => $category->id])
            );
        }
    }
}
