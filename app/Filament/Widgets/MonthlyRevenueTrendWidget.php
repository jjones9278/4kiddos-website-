<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Enums\PaymentStatus;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MonthlyRevenueTrendWidget extends ChartWidget
{
    protected static ?string $heading = 'Platform Revenue Trend (Last 6 Months)';
    protected static ?int $sort = -2;
    // protected int|string|array $columnSpan = 'full';
    protected static ?string $maxHeight = '200px';

    protected function getData(): array
    {
        $data = $this->getMonthlyRevenue();

        return [
            'datasets' => [
                [
                    'label' => 'Platform Revenue',
                    'data' => $data['revenue'],
                    'fill' => false,
                    'borderColor' => '#10b981', // emerald-500
                    'backgroundColor' => '#10b981',
                    'tension' => 0.2,
                ],
            ],
            'labels' => $data['months'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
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
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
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

    private function getMonthlyRevenue(): array
    {
        $months = collect();
        $revenue = collect();

        // Get the last 6 months
        $lastSixMonths = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $lastSixMonths->put(
                $date->format('Y-m'),
                [
                    'label' => $date->format('M Y'),
                    'revenue' => 0,
                ]
            );
        }

        // Query the monthly platform fees
        $monthlyRevenue = Order::where('payment_status', PaymentStatus::Paid)
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->select(
                DB::raw('SUM(platform_fee) as revenue'),
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // Merge the results
        foreach ($lastSixMonths as $yearMonth => $monthData) {
            $months->push($monthData['label']);
            
            if (isset($monthlyRevenue[$yearMonth])) {
                $revenue->push((float) $monthlyRevenue[$yearMonth]->revenue);
            } else {
                $revenue->push(0);
            }
        }

        return [
            'months' => $months->toArray(),
            'revenue' => $revenue->toArray(),
        ];
    }
}