<?php

// app/Filament/Resources/HostProfileResource/Pages/HostDashboardView.php
namespace App\Filament\Resources\HostProfileResource\Pages;

use App\Enums\TransactionType;
use Carbon\Carbon;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Enums\PaymentStatus;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\DB;
use App\Filament\Resources\HostProfileResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;

class HostDashboardView extends Page
{
    use InteractsWithRecord;
    protected static string $resource = HostProfileResource::class;
    
    protected static string $view = 'filament.resources.host-profile-resource.pages.host-dashboard-view';
    
    public function getTitle(): string
    {
        return "Host Dashboard: {$this->record->business_name}";
    }
    
    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        static::authorizeResourceAccess();
    }
    
    public function getViewData(): array
    {
        $host = $this->record->user;
        // dd($host);
        
        // Get stats for events created by this host
        $totalEvents = Event::where('organizer_id', $host->id)->count();
        $activeEvents = Event::where('organizer_id', $host->id)
            ->where('end_date', '>=', now())
            ->count();

        // Get ticket sales data
        $eventsIds = Event::where('organizer_id', $host->id)->pluck('id');
        // $totalTicketsSold = Ticket::whereIn('event_id', $eventsIds)->count();
        $totalTicketsSold = Ticket::whereIn('event_id', $eventsIds)->sum('sold');

        // dd($soldTickets);
        
        // Get earnings data
        $totalEarnings = Order::whereIn('event_id', $eventsIds)
            ->where('payment_status', PaymentStatus::Paid)
            ->sum('host_earning');
        
        // Get recent orders
        $recentOrders = Order::whereIn('event_id', $eventsIds)
            ->where('payment_status', PaymentStatus::Paid)
            ->with(['user', 'event'])
            ->latest()
            ->take(5)
            ->get();
        
        // Get upcoming events
        $upcomingEvents = Event::where('organizer_id', $host->id)
            ->where('start_date', '>', now())
            ->where('start_date', '<', now()->addDays(30))
            ->orderBy('start_date')
            ->take(5)
            ->get();
        
        // Get top performing events
        $topEvents = Order::whereIn('event_id', $eventsIds)
            ->where('payment_status', PaymentStatus::Paid)
            ->select('event_id', 
                DB::raw('SUM(host_earning) as total_earnings'), 
                DB::raw('COUNT(*) as ticket_count')
            )
            ->groupBy('event_id')
            ->orderBy('total_earnings', 'desc')
            ->with('event')
            ->take(3)
            ->get();
        
        // Check if Stripe is connected
        $isStripeConnected = !empty($host->stripe_account_id);
        
        // Get wallet balance
        $walletBalance = $host->wallet ? $host->wallet->balance : 0;
        
        // Monthly earnings over the past 6 months
        $monthlyEarnings = Order::whereIn('event_id', $eventsIds)
            ->where('payment_status', PaymentStatus::Paid)
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(host_earning) as earnings')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'earnings' => $item->earnings,
                ];
            });

        // Get ticket sales breakdown data
        // NEW: Get ticket sales breakdown by event
        $ticketSalesByEvent = Order::whereIn('event_id', $eventsIds)
            ->where('payment_status', 'paid')
            ->select('event_id', DB::raw('COUNT(*) as order_count'), DB::raw('SUM(total_amount) as total_sales'))
            ->with('event:id,title')
            ->groupBy('event_id')
            ->orderByDesc('total_sales')
            ->take(5)
            ->get();
            
        // NEW: Get ticket sales breakdown by ticket type
        $ticketSalesByType = Ticket::whereIn('event_id', $eventsIds)
            ->select(
                'name',
                'quantity',
                'sold',
                DB::raw('COUNT(*) as ticket_count'),
                DB::raw('SUM(sold * price) as total_sales')
            )
            ->groupBy('name', 'quantity','sold')
            ->orderByDesc('total_sales')
            ->get();

            // dd($ticketSalesByType);
            
        // NEW: Get recent transactions
        $recentTransactions = DB::table('transactions')
            ->where('user_id', $host->id)
            ->where(function($query) use ($eventsIds) {
                $query->where('type', TransactionType::Earning);
                    // ->orWhereIn('order_id', function($subquery) use ($eventsIds) {
                    //     $subquery->select('id')
                    //         ->from('orders')
                    //         ->whereIn('event_id', $eventsIds);
                    // });
            })
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

            // dd($recentTransactions);
            
        // NEW: Calculate monthly sales data for chart
        $monthlySales = Order::whereIn('event_id', $eventsIds)
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(host_earning) as earnings'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $date = Carbon::createFromFormat('Y-m', $item->month);
                return [
                    'month' => $date->format('M Y'),
                    'earnings' => round($item->earnings, 2),
                    'orders' => $item->orders
                ];
            });
        
            
        return [
            'host' => $host,
            'totalEvents' => $totalEvents,
            'activeEvents' => $activeEvents,
            'totalTicketsSold' => $totalTicketsSold,
            'totalEarnings' => $totalEarnings,
            'recentOrders' => $recentOrders,
            'upcomingEvents' => $upcomingEvents,
            'topEvents' => $topEvents,
            'isStripeConnected' => $isStripeConnected,
            'walletBalance' => $walletBalance,
            'monthlyEarnings' => $monthlyEarnings,

            'ticketSalesByEvent' => $ticketSalesByEvent,
            'ticketSalesByType' => $ticketSalesByType, 
            'recentTransactions' => $recentTransactions,
            'monthlySales' => $monthlySales,
        ];
    }
}
