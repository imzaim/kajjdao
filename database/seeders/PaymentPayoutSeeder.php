<?php

namespace Database\Seeders;

use App\Models\Work;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\AgentProfile;
use Illuminate\Database\Seeder;

class PaymentPayoutSeeder extends Seeder
{
    public function run(): void
    {
        $works = Work::all();
        $agents = AgentProfile::where('status', 'verified')->get();

        if ($works->isEmpty() || $agents->isEmpty()) {
            $this->command->error('প্রথমে WorkSeeder ও AgentProfileSeeder চালান।');
            return;
        }

        // ১. প্রতিটি কাজের জন্য পেমেন্ট রেকর্ড (গ্রাহক থেকে টাকা আসা)
        foreach ($works as $work) {
            Payment::create([
                'work_id' => $work->id,
                'amount' => $work->service_charge + $work->travel_charge,
                'type' => 'service_charge',
                'method' => $work->payment_method,
                'status' => 'completed',
                'transaction_id' => 'TRX' . rand(100000, 999999),
                'paid_at' => now()->subHours(rand(1, 24)),
            ]);

            // পণ্যের মূল্য থাকলে আলাদা পেমেন্ট
            if ($work->product_cost > 0) {
                Payment::create([
                    'work_id' => $work->id,
                    'amount' => $work->product_cost,
                    'type' => 'product_cost',
                    'method' => $work->payment_method,
                    'status' => 'completed',
                    'transaction_id' => 'TRX' . rand(100000, 999999),
                    'paid_at' => now()->subHours(rand(1, 24)),
                ]);
            }
        }

        // ২. এজেন্টদের পেআউট রেকর্ড (এজেন্টকে টাকা দেওয়া)
        foreach ($agents as $agent) {
            $totalEarnings = $agent->works()->sum('service_charge');
            $payoutAmount = $totalEarnings * 0.85; // ৮৫% এজেন্ট পায়, ১৫% প্ল্যাটফর্ম ফি

            Payout::create([
                'agent_id' => $agent->id,
                'amount' => $payoutAmount,
                'method' => 'bkash',
                'status' => 'paid',
                'transaction_id' => 'PAY' . rand(100000, 999999),
                'paid_at' => now()->subHours(rand(1, 12)),
            ]);
        }

        $this->command->info('পেমেন্ট ও পেআউট রেকর্ড সফলভাবে তৈরি হয়েছে!');
    }
}