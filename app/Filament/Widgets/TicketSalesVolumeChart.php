<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TicketSalesVolumeChart extends ChartWidget
{
    protected static ?string $heading = 'Ticket Sales Volume';
    protected static ?string $pollingInterval = '15m';
    // protected static ?string $maxHeight = '400px';
    protected int | string | array $columnSpan = 'full';
    public ?Event $event = null;

    public function mount(?int $eventId = null): void
    {
        if ($eventId) {
            $this->event = Event::find($eventId);
        }
    }

    protected function getData(): array
    {
        // Apply permission filtering based on user role
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');
        
        // Base query for orders
        $query = Order::query()
            ->select([
                DB::raw('DATE(orders.created_at) as date'),
                DB::raw('COUNT(DISTINCT orders.id) as order_count'),
                DB::raw('SUM(order_items.quantity) as tickets_sold')
            ])
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('tickets', 'order_items.ticket_id', '=', 'tickets.id')
            ->where('orders.payment_status', 'paid')
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->orderBy('date');
            
        // Apply filters based on specific event or user permissions
        if ($this->event) {
            // If a specific event is selected, filter by that event
            $query->where('tickets.event_id', $this->event->id);
        } elseif (!$isAdmin) {
            // For non-admins without a specific event, show only their organized events
            $query->join('events', 'tickets.event_id', '=', 'events.id')
                  ->where('events.organizer_id', $user->id);
        }
        
        // Get sales data for the last 30 days
        $startDate = now()->subDays(29)->startOfDay();
        $endDate = now()->endOfDay();
        $query->whereBetween('orders.created_at', [$startDate, $endDate]);
        
        $salesData = $query->get();
        
        // Create a collection of all dates in the range
        $dateRange = collect();
        for ($date = clone $startDate; $date <= $endDate; $date->addDay()) {
            $dateRange->push($date->format('Y-m-d'));
        }
        
        // Map sales data to the date range, filling in zeros for days with no sales
        $formattedData = $dateRange->map(function ($date) use ($salesData) {
            $daySales = $salesData->firstWhere('date', $date);
            
            return [
                'date' => $date,
                'formattedDate' => \Carbon\Carbon::parse($date)->format('M d'),
                'tickets' => $daySales ? (int) $daySales->tickets_sold : 0,
                'orders' => $daySales ? (int) $daySales->order_count : 0,
            ];
        });
        
        return [
            'datasets' => [
                [
                    'label' => 'Tickets Sold',
                    'data' => $formattedData->pluck('tickets')->toArray(),
                    'borderColor' => '#36A2EB',
                    'backgroundColor' => 'rgba(54, 162, 235, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Orders',
                    'data' => $formattedData->pluck('orders')->toArray(),
                    'borderColor' => '#FF6384',
                    'backgroundColor' => 'rgba(255, 99, 132, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $formattedData->pluck('formattedDate')->toArray(),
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
}