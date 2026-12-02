<?php

namespace Database\Seeders;

use App\Models\Dispute;
use App\Models\Work;
use Illuminate\Database\Seeder;

class DisputeSeeder extends Seeder
{
    public function run(): void
    {
        $works = Work::all();
        if ($works->isEmpty()) {
            $this->command->error('আগে WorkSeeder চালান।');
            return;
        }

        $samples = [
            [
                'category' => 'delay',
                'priority' => 'high',
                'status'   => 'open',
                'description' => 'এজেন্ট ৩ ঘণ্টা দেরি করছে, বারবার সময় বদলাচ্ছে।',
                'agent_response' => 'ট্রাফিক জ্যামে আটকে ছিলাম, গ্রাহককে জানিয়েছিলাম।',
                'sla_hours' => 24,
            ],
            [
                'category' => 'quality',
                'priority' => 'medium',
                'status'   => 'investigating',
                'description' => 'দই পৌঁছানোর সময় টক হয়ে গেছে, ছবি পাঠিয়েছি।',
                'agent_response' => 'প্যাকেজিং ঠিক ছিল, গরমে সমস্যা হতে পারে।',
                'sla_hours' => 72,
            ],
            [
                'category' => 'behavior',
                'priority' => 'low',
                'status'   => 'resolved',
                'description' => 'এজেন্ট অতিরিক্ত টাকা চেয়েছে।',
                'agent_response' => 'যাতায়াতের কথা বলেছিলাম, চাইনি।',
                'resolution_note' => 'এজেন্টকে লিখিত সতর্কতা; আচরণবিধি মেনে চলতে বলা হয়েছে।',
                'resolution_type' => 'warning',
                'sla_hours' => 24,
                'resolved' => true,
            ],
            [
                'category' => 'payment',
                'priority' => 'high',
                'status'   => 'open',
                'description' => 'কাজ শেষ করেছি কিন্তু পারিশ্রমিক ছাড় হয়নি।',
                'agent_response' => null,
                'sla_hours' => -2, // SLA পার হয়ে গেছে
            ],
        ];

        foreach ($samples as $i => $s) {
            $work = $works->get($i % $works->count());

            $dispute = Dispute::create([
                'work_id'          => $work->id,
                'reported_by'      => $s['category'] === 'payment' ? 'agent' : 'customer',
                'category'         => $s['category'],
                'priority'         => $s['priority'],
                'status'           => $s['status'],
                'description'      => $s['description'],
                'agent_response'   => $s['agent_response'],
                'resolution_note'  => $s['resolution_note'] ?? null,
                'resolution_type'  => $s['resolution_type'] ?? null,
                'sla_deadline'     => now()->addHours($s['sla_hours']),
                'resolved_at'      => !empty($s['resolved']) ? now()->subDays(2) : null,
            ]);
        }

        $this->command->info('৪টি অভিযোগ তৈরি হয়েছে!');
    }
}
