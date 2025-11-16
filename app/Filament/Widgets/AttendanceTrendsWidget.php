<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\EventAttendee;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

// class AttendanceTrendsWidget extends ChartWidget
// {
//     protected static ?string $heading = 'Attendance Trends';
//     protected static ?string $pollingInterval = '15m';
    
//     public ?Event $event = null;
//     protected int $daysToShow = 14;
    
//     public function mount(?int $eventId = null): void
//     {
//         if ($eventId) {
//             $this->event = Event::find($eventId);
//         }
//     }
    
//     protected function getData(): array
//     {
//         $query = EventAttendee::query()
//             ->selectRaw('DATE(check_in_time) as check_in_date, COUNT(*) as attendee_count')
//             ->whereNotNull('check_in_time')
//             ->groupBy('check_in_date')
//             ->orderBy('check_in_date');

//         if ($this->event) {
//             $query->where('event_id', $this->event->id);
//         }
        
//         $attendanceData = $query->get();
        
//         // Get date range for the last 14 days
//         $endDate = now();
//         $startDate = now()->subDays($this->daysToShow);
//         $dateRange = [];
        
//         for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
//             $dateRange[$date->format('Y-m-d')] = 0;
//         }
        
//         // Populate with actual data
//         foreach ($attendanceData as $record) {
//             $checkInDate = $record->check_in_date;
//             if (array_key_exists($checkInDate, $dateRange)) {
//                 $dateRange[$checkInDate] = $record->attendee_count;
//             }
//         }
        
//         return [
//             'datasets' => [
//                 [
//                     'label' => 'Daily Attendance',
//                     'data' => array_values($dateRange),
//                     'fill' => false,
//                     'borderColor' => '#4BC0C0',
//                     'tension' => 0.1
//                 ]
//             ],
//             'labels' => array_map(function ($date) {
//                 return Carbon::parse($date)->format('M d');
//             }, array_keys($dateRange)),
//         ];
//     }
    
//     protected function getType(): string
//     {
//         return 'line';
//     }

//     public static function canView(): bool
//     {
//         return auth()->user()->hasRole('admin');
//     }

// }