<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AgentProfile;
use Illuminate\Support\Facades\Hash;

class AgentProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agents = [
            [
                'name' => 'রফিকুল ইসলাম',
                'phone' => '01822000001',
                'email' => 'rafiq@kajjdao.test',
                'district' => 'ঢাকা',
                'vehicle' => '🛵 মোটরসাইকেল',
                'skills' => ['ডেলিভারি', 'ডকুমেন্ট', 'টু-লেট সার্চ'],
                'rating' => 4.9, 'jobs_done' => 213, 'earnings' => 42000,
                'kyc_nid' => true, 'kyc_selfie' => true, 'kyc_references' => true, 'kyc_training' => true,
                'status' => 'verified', 'is_online' => true,
            ],
            [
                'name' => 'নাসরিন আক্তার',
                'phone' => '01822000002',
                'email' => 'nasrin@kajjdao.test',
                'district' => 'কুমিল্লা',
                'vehicle' => '🚌 লোকাল ট্রান্সপোর্ট',
                'skills' => ['জন্ম নিবন্ধন', 'ডকুমেন্ট', 'অফিস ফলো-আপ'],
                'rating' => 4.8, 'jobs_done' => 156, 'earnings' => 31200,
                'kyc_nid' => true, 'kyc_selfie' => true, 'kyc_references' => true, 'kyc_training' => true,
                'status' => 'verified', 'is_online' => true,
            ],
            [
                'name' => 'সবুজ মিয়া',
                'phone' => '01822000003',
                'email' => 'sabuj@kajjdao.test',
                'district' => 'কিশোরগঞ্জ',
                'vehicle' => '🚆 রুট: ঢাকা–কিশোরগঞ্জ',
                'skills' => ['কেনাকাটা', 'রুট-ডেলিভারি'],
                'rating' => 4.7, 'jobs_done' => 98, 'earnings' => 19600,
                'kyc_nid' => true, 'kyc_selfie' => true, 'kyc_references' => false, 'kyc_training' => false,
                'status' => 'pending', 'is_online' => false,
            ],
            [
                'name' => 'তানভীর হাসান',
                'phone' => '01822000004',
                'email' => 'tanvir@kajjdao.test',
                'district' => 'ঢাকা',
                'vehicle' => '🏗️ সিভিল সুপারভাইজার',
                'skills' => ['নির্মাণ তদারকি', 'সিসিটিভি', 'সয়েল টেস্ট'],
                'rating' => 4.9, 'jobs_done' => 74, 'earnings' => 88800,
                'kyc_nid' => true, 'kyc_selfie' => true, 'kyc_references' => true, 'kyc_training' => true,
                'status' => 'verified', 'is_online' => true,
            ],
            [
                'name' => 'জসিম উদ্দিন',
                'phone' => '01822000005',
                'email' => 'jasim@kajjdao.test',
                'district' => 'ঢাকা',
                'vehicle' => '🧰 টুলকিটসহ',
                'skills' => ['ইলেকট্রিক', 'প্লাম্বিং', 'রাজমিস্ত্রি'],
                'rating' => 4.6, 'jobs_done' => 180, 'earnings' => 36000,
                'kyc_nid' => true, 'kyc_selfie' => true, 'kyc_references' => true, 'kyc_training' => false,
                'status' => 'pending', 'is_online' => false,
            ],
        ];

        foreach ($agents as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make('password'),
                ]
            );

            AgentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'district' => $data['district'],
                    'nid_masked' => '****' . substr($data['phone'], -4),
                    'vehicle' => $data['vehicle'],
                    'skills' => $data['skills'],
                    'rating' => $data['rating'],
                    'jobs_done' => $data['jobs_done'],
                    'earnings' => $data['earnings'],
                    'kyc_nid' => $data['kyc_nid'],
                    'kyc_selfie' => $data['kyc_selfie'],
                    'kyc_references' => $data['kyc_references'],
                    'kyc_training' => $data['kyc_training'],
                    'status' => $data['status'],
                    'is_online' => $data['is_online'],
                ]
            );
        }
    }
}
