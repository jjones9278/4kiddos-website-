<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

// class EventModeAnalysisWidget extends ChartWidget
// {
//     protected static ?string $heading = 'Event Mode Analysis';
//     // protected static ?string $pollingInterval = '30m';
//     protected static ?string $pollingInterval = null;
    
//     protected function getData(): array
//     {
//         // Get counts by month for the last 6 months
//         $startDate = Carbon::now()->subMonths(5)->startOfMonth();
        
//         $monthlyData = Event::query()
//             ->select(
//                 DB::raw('YEAR(start_date) as year'),
//                 DB::raw('MONTH(start_date) as month'),
//                 'event_mode',
//                 DB::raw('COUNT(*) as count')
//             )
//             ->where('start_date', '>=', $startDate)
//             ->where('status', 'published')
//             ->groupBy('year', 'month', 'event_mode')
//             ->orderBy('year')
//             ->orderBy('month')
//             ->get();
        
//         // Process into chart format
//         $months = [];
//         $offlineData = [];
//         $onlineData = [];
//         $hybridData = [];
        
//         // Initialize with zeros
//         for ($i = 0; $i < 6; $i++) {
//             $currentMonth = $startDate->copy()->addMonths($i);
//             $months[] = $currentMonth->format('M Y');
//             $offlineData[$currentMonth->format('Y-m')] = 0;
//             $onlineData[$currentMonth->format('Y-m')] = 0;
//             $hybridData[$currentMonth->format('Y-m')] = 0;
//         }
        
//         // Fill with actual data
//         foreach ($monthlyData as $item) {
//             $key = sprintf('%04d-%02d', $item->year, $item->month);
            
//             if ($item->event_mode === 'offline') {
//                 $offlineData[$key] = $item->count;
//             } elseif ($item->event_mode === 'online') {
//                 $onlineData[$key] = $item->count;
//             } elseif ($item->event_mode === 'hybrid') {
//                 $hybridData[$key] = $item->count;
//             }
//         }
        
//         return [
//             'datasets' => [
//                 [
//                     'label' => 'Offline Events',
//                     'data' => array_values($offlineData),
//                     'backgroundColor' => 'rgba(54, 162, 235, 0.7)',
//                     'borderColor' => 'rgb(54, 162, 235)',
//                     'borderWidth' => 1,
//                 ],
//                 [
//                     'label' => 'Online Events',
//                     'data' => array_values($onlineData),
//                     'backgroundColor' => 'rgba(255, 99, 132, 0.7)',
//                     'borderColor' => 'rgb(255, 99, 132)',
//                     'borderWidth' => 1,
//                 ],
//                 [
//                     'label' => 'Hybrid Events',
//                     'data' => array_values($hybridData),
//                     'backgroundColor' => 'rgba(75, 192, 192, 0.7)',
//                     'borderColor' => 'rgb(75, 192, 192)',
//                     'borderWidth' => 1,
//                 ],
//             ],
//             'labels' => $months,
//         ];
//     }
    
//     protected function getType(): string
//     {
//         return 'bar';
//     }
// }