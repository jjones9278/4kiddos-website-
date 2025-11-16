<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Enums\PaymentStatus;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RevenueTrendWidget extends ChartWidget
{
    protected static ?string $heading = 'Platform Revenue Trend (Last 30 Days)';
    protected static ?string $maxHeight = '200px';
    // protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -2;
    
    public function getHeading(): string
    {
        return 'Platform Revenue Trend (Last 30 Days)';
    }

    protected function getData(): array
    {
        $revenueByDay = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(platform_fee) as revenue')
            )
            ->where('payment_status', PaymentStatus::Paid)
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Fill in missing dates with zero revenue
        $dates = [];
        $revenues = [];
        
        // Create a map of all dates in the range
        $dateRange = collect();
        $startDate = now()->subDays(30)->startOfDay();
        $endDate = now()->endOfDay();
        
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $dateString = $date->format('Y-m-d');
            $dates[] = $date->format('M d');
            $dateRange[$dateString] = 0;
        }
        
        // Fill in actual revenue data
        foreach ($revenueByDay as $item) {
            $dateString = $item->date;
            $dateRange[$dateString] = (float) $item->revenue;
        }
        
        // Extract values for the chart
        $revenues = array_values($dateRange->toArray());

        return [
            'datasets' => [
                [
                    'label' => 'Platform Revenue ($)',
                    'data' => $revenues,
                    'fill' => [
                        'target' => 'origin',
                        'above' => 'rgba(40, 169, 146, 0.1)',
                    ],
                    'borderColor' => 'rgb(40, 169, 146)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $dates,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                ],
                'tooltip' => [
                    'mode' => 'index',
                    'intersect' => false,
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];
    }
    

    protected function getType(): string
    {
        return 'line';
    }
}
