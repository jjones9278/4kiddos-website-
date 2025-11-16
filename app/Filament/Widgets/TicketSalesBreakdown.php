<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

// class TicketSalesBreakdown extends ChartWidget
// {
//     protected static ?string $heading = 'Ticket Sales Breakdown';
//     protected static ?string $pollingInterval = '15m';
//     // protected int | string | array $columnSpan = 'full';
//     protected static ?string $maxHeight = '300px';
    
//     public ?Event $event = null;
    
//     public function mount(?int $eventId = null):void
//     {
//         if ($eventId) {
//             $this->event = Event::find($eventId);
//         }
//     }
    
//     protected function getData(): array
//     {
//         $query = Ticket::query()
//             ->select([
//                 'tickets.name',
//                 DB::raw('COUNT(order_items.id) as sold_count'),
//                 DB::raw('SUM(order_items.price * order_items.quantity) as revenue')
//             ])
//             ->leftJoin('order_items', 'tickets.id', '=', 'order_items.ticket_id')
//             ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
//             ->where('orders.payment_status', 'paid')
//             ->orWhereNull('orders.id')
//             ->groupBy('tickets.id', 'tickets.name');
            
//         if ($this->event) {
//             $query->where('tickets.event_id', $this->event->id);
//         }
        
//         $ticketData = $query->get();
        
//         return [
//             'datasets' => [
//                 [
//                     'label' => 'Tickets Sold',
//                     'data' => $ticketData->pluck('sold_count')->toArray(),
//                     'backgroundColor' => ['#36A2EB', '#FF6384', '#4BC0C0', '#FFCE56', '#9966FF', '#FF9F40'],
//                 ],
//             ],
//             'labels' => $ticketData->pluck('name')->toArray(),
//         ];
//     }
    
//     protected function getType(): string
//     {
//         return 'bar';
//     }
// }
class TicketSalesBreakdown extends ChartWidget
{
    protected static ?string $heading = 'Ticket Sales Breakdown';
    protected static ?string $pollingInterval = '15m';
    protected static ?string $maxHeight = '300px';

    public ?Event $event = null;

    public function mount(?int $eventId = null): void
    {
        if ($eventId) {
            $this->event = Event::find($eventId);
        }
    }

    protected function getData(): array
    {
        // Base query
        $query = Ticket::query()
            ->select([
                'tickets.name',
                DB::raw('COUNT(order_items.id) as sold_count'),
                DB::raw('SUM(order_items.price * order_items.quantity) as revenue')
            ])
            ->leftJoin('order_items', 'tickets.id', '=', 'order_items.ticket_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where(function ($query) {
                $query->where('orders.payment_status', 'paid')
                    ->orWhereNull('orders.id');
            })
            ->groupBy('tickets.id', 'tickets.name');

        // Apply event-specific filter if provided
        if ($this->event) {
            $query->where('tickets.event_id', $this->event->id);
        } 
        // Otherwise, apply permission-based filtering
        else {
            $user = auth()->user();
            
            // Check if the user is an admin (you'll need to implement this check based on your auth system)
            $isAdmin = $user->isAdmin();
            // || $user->hasPermissionTo('view all ticket sales');
            
            // If not admin, limit to events organized by the user
            if (!$isAdmin) {
                $query->join('events', 'tickets.event_id', '=', 'events.id')
                      ->where('events.organizer_id', $user->id);
            }
        }

        $ticketData = $query->get();

        return [
            'datasets' => [
                [
                    'label' => 'Tickets Sold',
                    'data' => $ticketData->pluck('sold_count')->toArray(),
                    'backgroundColor' => ['#36A2EB', '#FF6384', '#4BC0C0', '#FFCE56', '#9966FF', '#FF9F40'],
                ],
            ],
            'labels' => $ticketData->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}