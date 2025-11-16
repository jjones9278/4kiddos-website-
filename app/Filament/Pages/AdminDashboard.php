<?php

namespace App\Filament\Pages;

use App\Enums\PaymentStatus;
use App\Models\OrganizerPayout;
use Filament\Pages\Page;
use Stripe\Payout;
use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Filament\Pages\Dashboard as BaseDashboard;

// class AdminDashboard extends Page
// {
//     protected static ?string $navigationLabel = 'Admin Dashboard';
    
//     protected static string $view = 'filament.pages.admin-dashboard';
    
//     protected static ?int $navigationSort = -3;
    
//     protected static ?string $navigationIcon = 'heroicon-o-home';
    
//     public static function shouldRegisterNavigation(): bool
//     {
//         return Auth::user()->function === 'admin';
//     }

//     public function getSubheading(): string
//     {
//         // return auth()->user()->hostProfile->business_name ." ( " . auth('')->user()->name ." )";
//         return "Welcome, " . auth()->user()->name;
//     }
    
//     public function mount(): void
//     {
//         // Redirect if not an admin
//         // if (Auth::user()->isAdmin()) {
//         //     redirect()->to(Dashboard::getUrl());
//         // }

//         if (auth()->user()->isHost()) {     

//             redirect()->route('filament.admin.pages.host-dashboard');

//         }elseif(auth()->user()->isAttendee()){

//             redirect()->route('filament.admin.pages.attendee-dashboard-view');

//         }
//     }

    
    
//     public function getTotalRevenue()
//     {
//         return Order::where('payment_status', PaymentStatus::Paid)
//             ->sum('platform_fee');
//     }
    
//     public function getTotalOrders()
//     {
//         return Order::where('payment_status', PaymentStatus::Paid)->count();
//     }
    
//     public function getTotalUsers()
//     {
//         return User::count();
//     }
    
//     public function getTotalEvents()
//     {
//         return Event::count();
//     }
    
//     public function getPendingPayouts()
//     {
//         return OrganizerPayout::where('status', 'pending')->count();
//     }
    
//     public function getRevenueByDay()
//     {
//         return Order::select(
//                 DB::raw('DATE(created_at) as date'),
//                 DB::raw('SUM(platform_fee) as revenue')
//             )
//             ->where('payment_status', PaymentStatus::Paid)
//             ->where('created_at', '>=', now()->subDays(30))
//             ->groupBy('date')
//             ->orderBy('date')
//             ->get();
//     }
    
//     public function getTopHosts()
//     {
//         return User::whereHas('hostProfile', function ($query) {
//                 $query->where('approval_status', 'approved');
//             })
//             ->withCount(['events'])
//             ->withSum(['orders' => function ($query) {
//                 $query->where('payment_status', PaymentStatus::Paid);
//             }], 'host_earning')
//             ->orderByDesc('orders_sum_host_earning')
//             ->limit(5)
//             ->get();
//     }
    
//     public function getPopularEvents()
//     {
//         return Event::withCount('tickets')
//             ->orderByDesc('tickets_count')
//             ->limit(5)
//             ->get();
//     }
    
//     public function getViewData(): array
//     {
//         return [
//             'totalRevenue' => $this->getTotalRevenue(),
//             'totalOrders' => $this->getTotalOrders(),
//             'totalUsers' => $this->getTotalUsers(),
//             'totalEvents' => $this->getTotalEvents(),
//             'pendingPayouts' => $this->getPendingPayouts(),
//             'revenueByDay' => $this->getRevenueByDay(),
//             'topHosts' => $this->getTopHosts(),
//             'popularEvents' => $this->getPopularEvents(),
//         ];
//     }
// }