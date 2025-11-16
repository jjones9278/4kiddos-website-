<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class EventStatusDistributionWidget extends ChartWidget
{
    protected static ?string $heading = 'Event Status Distribution';
    protected static ?string $pollingInterval = '30m';
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $statusCounts = Event::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statuses = ['draft', 'published', 'cancelled'];
        $colors = [
            'draft' => '#9CA3AF', // Gray
            'published' => '#10B981', // Green
            'cancelled' => '#EF4444', // Red
        ];

        $data = [];
        $backgroundColors = [];

        foreach ($statuses as $status) {
            $data[] = $statusCounts[$status] ?? 0;
            $backgroundColors[] = $colors[$status] ?? '#6366F1';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Events',
                    'data' => $data,
                    'backgroundColor' => $backgroundColors,
                ],
            ],
            'labels' => array_map(fn ($status) => ucfirst($status), $statuses),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}

// class EventStatusDistributionWidget extends ChartWidget
// {
//     protected static ?string $heading = 'Event Status Distribution';
//     protected static ?string $pollingInterval = '30m';
//     protected static ?string $maxHeight = '300px';

//     protected function getData(): array
//     {
//         // Apply permission filtering based on user role
//         $user = auth()->user();
//         $isAdmin = $user->isAdmin();
        
//         // Base query for event status counts
//         $query = Event::query();
        
//         // If not admin, only show events the user has organized
//         if (!$isAdmin) {
//             $query->where('organizer_id', $user->id);
//         }
        
//         $statusCounts = $query->select('status', DB::raw('count(*) as total'))
//             ->groupBy('status')
//             ->pluck('total', 'status')
//             ->toArray();
        
//         $statuses = ['draft', 'published', 'cancelled'];
//         $colors = [
//             'draft' => '#9CA3AF',     // Gray
//             'published' => '#10B981', // Green
//             'cancelled' => '#EF4444', // Red
//         ];
        
//         $data = [];
//         $backgroundColors = [];
        
//         foreach ($statuses as $status) {
//             $data[] = $statusCounts[$status] ?? 0;
//             $backgroundColors[] = $colors[$status] ?? '#6366F1';
//         }
        
//         return [
//             'datasets' => [
//                 [
//                     'label' => 'Events',
//                     'data' => $data,
//                     'backgroundColor' => $backgroundColors,
//                 ],
//             ],
//             'labels' => array_map(fn ($status) => ucfirst($status), $statuses),
//         ];
//     }

//     protected function getType(): string
//     {
//         return 'pie';
//     }
    
//     // protected function getOptions(): array
//     // {
//     //     return [
//     //         'plugins' => [
//     //             'legend' => [
//     //                 'position' => 'right',
//     //             ],
//     //             'tooltip' => [
//     //                 'callbacks' => [
//     //                     'label' => "function(context) {
//     //                         var label = context.label || '';
//     //                         var value = context.raw || 0;
//     //                         var total = context.chart.data.datasets[0].data.reduce(function(a, b) { return a + b; }, 0);
//     //                         var percentage = Math.round((value / total) * 100);
//     //                         return label + ': ' + value + ' (' + percentage + '%)';
//     //                     }",
//     //                 ],
//     //             ],
//     //         ],
//     //         'responsive' => true,
//     //         'maintainAspectRatio' => false,
//     //     ];
//     // }
// }