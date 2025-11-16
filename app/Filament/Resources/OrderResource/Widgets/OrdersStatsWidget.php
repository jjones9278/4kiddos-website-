<?php

namespace App\Filament\Resources\OrderResource\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

// class OrdersStatsWidget extends BaseWidget
// {
//     protected static ?string $pollingInterval = '15m';
//     protected function getStats(): array
//     {
//         $totalOrders = Order::count();
//         $totalRevenue = Order::where('status', 'paid')->sum('total');
//         $averageOrderValue = Order::where('status', 'paid')->avg('total') ?? 0;
//         $conversionRate = Order::count() > 0 
//             ? round((Order::where('status', 'paid')->count() / $totalOrders) * 100, 1) 
//             : 0;
        
//         // Get trend data for the last 7 days
//         $lastWeekOrders = Order::where('created_at', '>=', now()->subDays(7))
//             ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
//             ->groupBy('date')
//             ->pluck('count', 'date')
//             ->toArray();
        
//         // Format for chart
//         $trend = [];
//         for ($i = 6; $i >= 0; $i--) {
//             $date = now()->subDays($i)->format('Y-m-d');
//             $trend[] = $lastWeekOrders[$date] ?? 0;
//         }

//         return [
//             Stat::make('Total Orders', number_format($totalOrders))
//                 ->description('All orders in the system')
//                 ->descriptionIcon('heroicon-o-shopping-cart')
//                 ->chart($trend)
//                 ->color('primary'),
                
//             Stat::make('Total Revenue', '$ ' . number_format($totalRevenue, 2))
//                 ->description('From paid orders')
//                 ->descriptionIcon('heroicon-o-currency-dollar')
//                 ->chart($trend)
//                 ->color('success'),
                
//             Stat::make('Average Order Value', '$ ' . number_format($averageOrderValue, 2))
//                 ->description('For paid orders')
//                 ->descriptionIcon('heroicon-o-calculator')
//                 ->chart($trend)
//                 ->color('warning'),
                
//             Stat::make('Conversion Rate', $conversionRate . '%')
//                 ->description('Orders that converted to paid')
//                 ->descriptionIcon('heroicon-o-arrow-trending-up')
//                 ->chart($trend)
//                 ->color('info'),
//         ];
//     }
// }

class OrdersStatsWidget extends BaseWidget
{
    // protected static ?string $pollingInterval = '15m';
    protected static ?string $pollingInterval = null;
    
    protected function getStats(): array
    {
        // Get user and check permissions
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');
        
        // Base queries
        $ordersQuery = Order::query();
        $paidOrdersQuery = Order::where('orders.payment_status', 'paid');
        
        // Apply permission filtering
        if (!$isAdmin) {
            // Join with relevant tables to filter by organizer
            $ordersQuery->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('tickets', 'order_items.ticket_id', '=', 'tickets.id')
                ->join('events', 'tickets.event_id', '=', 'events.id')
                ->where('events.organizer_id', $user->id)
                ->distinct();
                
            $paidOrdersQuery->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('tickets', 'order_items.ticket_id', '=', 'tickets.id')
                ->join('events', 'tickets.event_id', '=', 'events.id')
                ->where('events.organizer_id', $user->id)
                ->distinct();
        }
        
        // Calculate stats
        $totalOrders = $ordersQuery->count('orders.id');
        $totalRevenue = $paidOrdersQuery->sum('orders.total_amount');
        $averageOrderValue = $paidOrdersQuery->avg('orders.total_amount') ?? 0;
        
        // Get paid orders count for conversion rate
        $paidOrdersCount = clone $paidOrdersQuery;
        $paidCount = $paidOrdersCount->count('orders.id');
        
        $conversionRate = $totalOrders > 0
            ? round(($paidCount / $totalOrders) * 100, 1)
            : 0;
        
        // Get trend data for the last 7 days
        $trendQuery = clone $ordersQuery;
        $lastWeekOrders = $trendQuery->where('orders.created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(orders.created_at) as date, COUNT(DISTINCT orders.id) as count')
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();
        
        // Format for chart
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $trend[] = $lastWeekOrders[$date] ?? 0;
        }
        
        return [
            Stat::make('Total Orders', number_format($totalOrders))
                ->description('All orders in the system')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->chart($trend)
                ->color('primary'),
                
            Stat::make('Total Revenue', '$ ' . number_format($totalRevenue, 2))
                ->description('From paid orders')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->chart($trend)
                ->color('success'),
                
            Stat::make('Average Order Value', '$ ' . number_format($averageOrderValue, 2))
                ->description('For paid orders')
                ->descriptionIcon('heroicon-o-calculator')
                ->chart($trend)
                ->color('warning'),
                
            Stat::make('Conversion Rate', $conversionRate . '%')
                ->description('Orders that converted to paid')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->chart($trend)
                ->color('info'),
        ];
    }
}