<?php

// app/Filament/Pages/HostDashboard.php
namespace App\Filament\Pages;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Filament\Pages\Page;
use App\Enums\PaymentStatus;
use App\Enums\TransactionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Filament\Support\Facades\FilamentView;

class HostDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Host Dashboard';
    protected static ?string $title = 'Host Dashboard';
    // protected static ?string $navigationGroup = 'Host Management';
    protected static ?int $navigationSort = -2;
    
    protected static string $view = 'filament.pages.host-dashboard';

    public function getSubheading(): string
    {
        // return auth()->user()->hostProfile->business_name ." ( " . auth('')->user()->name ." )";
        return "Welcome, " . auth()->user()->name;
    }
    
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && (auth()->user()->isHost());
    }
    public function mount(): void
    {
        // Redirect regular attendees
        if (!auth()->user()->isHost() && !auth()->user()->isAdmin()) {
            redirect()->route('filament.admin.pages.attendee-dashboard-view');
        }
        
        // If host is not approved yet, redirect to pending page
        if (auth()->user()->isHost() && 
            auth()->user()->hostProfile && 
            auth()->user()->hostProfile->approval_status !== 'approved') {
            redirect()->route('filament.admin.pages.host-pending-approval');
        }
    }
    
    public function getViewData(): array
    {
        $user = Auth::user();
        
        // Get stats for events created by this host
        $totalEvents = Event::where('organizer_id', $user->id)->count();
        $activeEvents = Event::where('organizer_id', $user->id)
            ->where('end_date', '>=', now())
            ->count();
        
        // Get ticket sales data
        $eventsIds = Event::where('organizer_id', $user->id)->pluck('id');
        $totalTicketsSold = Ticket::whereIn('event_id', $eventsIds)->count();
        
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
        $upcomingEvents = Event::where('organizer_id', $user->id)
            ->where('start_date', '>', now())
            ->where('start_date', '<', now()->addDays(30))
            ->orderBy('start_date')
            ->take(5)
            ->get();
        
        // Check if Stripe is connected
        // $isStripeConnected = !empty($user->stripe_account_id);
        
        // Get wallet balance
        $walletBalance = $user->wallet ? $user->wallet->balance : 0;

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
                // DB::raw('COUNT(*) as ticket_count'),
                DB::raw('SUM(sold * price) as total_sales')
            )
            ->groupBy('name', 'quantity','sold')
            ->orderByDesc('total_sales')
            ->get();

            // dd($ticketSalesByType);
            
        // NEW: Get recent transactions
        $recentTransactions = DB::table('transactions')
            ->where('user_id', $user->id)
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
            'totalEvents' => $totalEvents,
            'activeEvents' => $activeEvents,
            'totalTicketsSold' => $totalTicketsSold,
            'totalEarnings' => $totalEarnings,
            'recentOrders' => $recentOrders,
            'upcomingEvents' => $upcomingEvents,
            // 'isStripeConnected' => $isStripeConnected,
            'walletBalance' => $walletBalance,
            'monthlyEarnings' => $monthlyEarnings,

            'ticketSalesByEvent' => $ticketSalesByEvent,
            'ticketSalesByType' => $ticketSalesByType, 
            'recentTransactions' => $recentTransactions,
            'monthlySales' => $monthlySales,
        ];
    }
}
