<?php

namespace App\Filament\Widgets;

use App\Models\Dispute;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DisputesWidget extends BaseWidget
{
    protected static ?int $sort = 4;
    protected function getStats(): array
    {
        $open        = Dispute::where('status', 'open')->count();
        $investig    = Dispute::where('status', 'investigating')->count();
        $resolved    = Dispute::where('status', 'resolved')->count();
        $overdue     = Dispute::whereNotIn('status', ['resolved', 'rejected'])
                         ->whereNotNull('sla_deadline')
                         ->where('sla_deadline', '<', now())
                         ->count();

        return [
            Stat::make('খোলা অভিযোগ', $open)
                ->description('সাড়া দেওয়া হয়নি')
                ->color('warning')
                ->icon('heroicon-o-exclamation-triangle'),

            Stat::make('তদারকিতে', $investig)
                ->description('সমাধান চলছে')
                ->color('info')
                ->icon('heroicon-o-magnifying-glass'),

            Stat::make('নিষ্পত্তি হয়েছে', $resolved)
                ->description('সম্পন্ন')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('SLA পার হয়েছে', $overdue)
                ->description('⚠ তাড়াহুড়ো করুন')
                ->color($overdue > 0 ? 'danger' : 'gray')
                ->icon('heroicon-o-clock'),
        ];
    }
}