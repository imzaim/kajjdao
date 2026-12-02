<?php

namespace App\Filament\Widgets;

use App\Models\Work;
use Filament\Widgets\ChartWidget;

class WorksChart extends ChartWidget
{
    // ⚠️ 'static' শব্দটি সরানো হয়েছে — এটাই মূল সমাধান
    protected ?string $heading = 'গত ৭ দিনের কাজ';
    protected static ?int $sort = 7;

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        // গত ৭ দিনের ডেটা লুপ করা
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = Work::whereDate('created_at', $date)->count();
            
            $data[] = $count;
            $labels[] = now()->subDays($i)->format('d M');
        }

        return [
            'datasets' => [
                [
                    'label' => 'কাজের সংখ্যা',
                    'data' => $data,
                    'backgroundColor' => '#F5A800',
                    'borderColor' => '#F5A800',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}