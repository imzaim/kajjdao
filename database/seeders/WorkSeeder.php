<?php

namespace Database\Seeders;

use App\Models\Work;
use App\Models\WorkEvent;
use App\Models\User;
use App\Models\AgentProfile;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WorkSeeder extends Seeder
{
    public function run(): void
    {
        // ১. একটি টেস্ট গ্রাহক (Customer) তৈরি করা (যদি না থাকে)
        // কারণ আমাদের আগে শুধু এজেন্টদের ইউজার ছিল
        $customer = User::firstOrCreate(
            ['email' => 'customer@kajjdao.test'],
            [
                'name' => 'আরিফ হোসেন (গ্রাহক)',
                'password' => Hash::make('password'),
            ]
        );

        // ২. যাচাইকৃত এজেন্ট এবং সার্ভিস নেওয়া
        $agent = AgentProfile::where('status', 'verified')->first();
        $service = Service::where('is_active', true)->first();

        if (!$agent || !$service) {
            $this->command->error('এজেন্ট বা সার্ভিস পাওয়া যায়নি! আগে AgentProfileSeeder ও ServiceSeeder চালান।');
            return;
        }

        // ৩. প্রপোজালের কেস স্টাডি অনুযায়ী ৪টি কাজ
        $worksData = [
            [
                'title' => 'গোয়ালার দই কিশোরগঞ্জে পৌঁছে দেওয়া',
                'description' => 'ঢাকার বিখ্যাত গোয়ালার দই (২ কেজি) কিনে কিশোরগঞ্জে মায়ের বাসায় পৌঁছে দেওয়া। রুট-ভিত্তিক ডেলিভারি।',
                'district' => 'কিশোরগঞ্জ',
                'from_address' => 'গোয়ালার দই, লক্ষ্মীবাজার, ঢাকা',
                'to_address' => 'ঝাউকান্দা, কিশোরগঞ্জ',
                'is_inter_district' => true,
                'urgency' => 'normal',
                'service_charge' => 100,
                'travel_charge' => 220,
                'product_cost' => 450,
                'payment_method' => 'cash',
                'status' => 'done',
                'rating' => 5,
            ],
            [
                'title' => 'জন্ম নিবন্ধন সংশোধন (প্রবাসী সেবা)',
                'description' => 'ছোট বোনের জন্ম নিবন্ধনে জন্মতারিখ সংশোধন — কুমিল্লা সিটি অফিসে ফলো-আপ ও সংশোধিত কপি বাসায় পৌঁছে দেওয়া।',
                'district' => 'কুমিল্লা',
                'from_address' => 'কুমিল্লা সিটি অফিস',
                'to_address' => 'রাজাপাড়া, কুমিল্লা',
                'is_inter_district' => false,
                'urgency' => 'normal',
                'service_charge' => 450,
                'travel_charge' => 180,
                'product_cost' => 0,
                'payment_method' => 'bkash',
                'status' => 'done',
                'rating' => 5,
            ],
            [
                'title' => 'টু-লেট ছবি সংগ্রহ (ধানমন্ডি)',
                'description' => 'ধানমন্ডি ৩২ ও জিগাতলায় ফ্যামিলি বাসার টু-লেট বিজ্ঞাপনের ছবি ও ভাড়া-তালিকা। ২ বেড, বাজেট ১৫-২০ হাজার।',
                'district' => 'ঢাকা',
                'from_address' => 'ধানমন্ডি ৩২',
                'to_address' => 'জিগাতলা',
                'is_inter_district' => false,
                'urgency' => 'express',
                'service_charge' => 250,
                'travel_charge' => 40,
                'product_cost' => 0,
                'payment_method' => 'bkash',
                'status' => 'working',
            ],
            [
                'title' => 'বাড়ি নির্মাণের সাপ্তাহিক তদারকি',
                'description' => 'গ্রাহক প্রবাসে আছেন। নির্মাণ সাইটে গিয়ে ছবি, ভিডিও ও অগ্রগতির রিপোর্ট পাঠানো।',
                'district' => 'ঢাকা',
                'from_address' => 'মিরপুর',
                'to_address' => 'মিরপুর',
                'is_inter_district' => false,
                'urgency' => 'normal',
                'service_charge' => 1500,
                'travel_charge' => 0,
                'product_cost' => 0,
                'payment_method' => 'bank',
                'status' => 'assigned',
            ],
        ];

        foreach ($worksData as $data) {
            // কাজ তৈরি করা
            $work = Work::create([
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'agent_id' => $agent->id, // ডেমোর জন্য সব কাজ একই এজেন্টকে দেওয়া হলো
                'title' => $data['title'],
                'description' => $data['description'],
                'district' => $data['district'],
                'from_address' => $data['from_address'],
                'to_address' => $data['to_address'],
                'is_inter_district' => $data['is_inter_district'],
                'urgency' => $data['urgency'],
                'service_charge' => $data['service_charge'],
                'travel_charge' => $data['travel_charge'],
                'product_cost' => $data['product_cost'],
                'payment_method' => $data['payment_method'],
                'status' => $data['status'],
                'stage_at' => now()->subHours(rand(1, 48)),
                'manual' => true,
                'rating' => $data['rating'] ?? null,
            ]);

            // টাইমলাইন ইভেন্ট তৈরি করা (প্রপোজালের ধাপ ১-৭ অনুযায়ী)
            $events = [
                ['event_type' => 'created', 'description' => 'কাজ তৈরি ও কোটেশন নিশ্চিত হয়েছে।'],
                ['event_type' => 'assigned', 'description' => $agent->user->name . ' কাজটি নিয়েছেন।'],
            ];

            // স্ট্যাটাস অনুযায়ী অতিরিক্ত ইভেন্ট
            if (in_array($data['status'], ['working', 'done'])) {
                $events[] = ['event_type' => 'enroute', 'description' => 'এজেন্ট গন্তব্যে রওনা হয়েছেন।'];
            }
            if ($data['status'] === 'done') {
                $events[] = ['event_type' => 'working', 'description' => 'কাজ সম্পাদন চলছে। ছবি পাঠানো হয়েছে।'];
                $events[] = ['event_type' => 'done', 'description' => 'কাজ সফলভাবে সম্পন্ন ও হস্তান্তর করা হয়েছে।'];
            }

            foreach ($events as $event) {
                WorkEvent::create([
                    'work_id' => $work->id,
                    'event_type' => $event['event_type'],
                    'description' => $event['description'],
                ]);
            }
        }

        $this->command->info('৪টি কাজ এবং তাদের টাইমলাইন সফলভাবে তৈরি হয়েছে!');
    }
}