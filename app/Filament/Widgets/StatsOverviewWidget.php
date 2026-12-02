<?php

namespace App\Filament\Widgets;

use App\Models\Work;
use App\Models\Payment;
use App\Models\AgentProfile;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected function getStats(): array
    {
        // মোট আয় হিসাব করা (যেখানে পেমেন্ট সম্পন্ন হয়েছে)
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        return [
            Stat::make('মোট কাজ', Work::count())
                ->description('সর্বমোট কাজের সংখ্যা')
                ->color('primary')
                ->icon('heroicon-o-briefcase'),

            Stat::make('সম্পন্ন কাজ', Work::where('status', 'done')->count())
                ->description('সফলভাবে শেষ হয়েছে')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('মোট আয়', '৳ ' . number_format($totalRevenue))
                ->description('গ্রাহকের দেওয়া টাকা')
                ->color('warning')
                ->icon('heroicon-o-currency-bangladeshi'),

            Stat::make('সক্রিয় এজেন্ট', AgentProfile::where('status', 'verified')->count())
                ->description('যাচাইকৃত এজেন্ট')
                ->color('info')
                ->icon('heroicon-o-users'),
        ];
    }
}