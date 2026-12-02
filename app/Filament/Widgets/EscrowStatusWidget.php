<?php

namespace App\Filament\Widgets;

use App\Models\Work;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EscrowStatusWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected function getStats(): array
    {
        $held     = Work::where('escrow_status', 'held')->sum('service_charge');
        $released = Work::where('escrow_status', 'released')->sum('service_charge');
        $refunded = Work::where('escrow_status', 'refunded')->sum('service_charge');

        return [
            Stat::make('এসক্রোতে আটক', '৳ ' . number_format($held))
                ->description('কাজ শেষ হলে ছাড় হবে')
                ->color('warning')
                ->icon('heroicon-o-lock-closed'),

            Stat::make('ছাড় হয়েছে', '৳ ' . number_format($released))
                ->description('এজেন্টকে দেওয়া হয়েছে')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('রিফান্ড', '৳ ' . number_format($refunded))
                ->description('গ্রাহককে ফেরত')
                ->color('danger')
                ->icon('heroicon-o-arrow-uturn-left'),
        ];
    }
}