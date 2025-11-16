<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\OrderItem;
use App\Enums\PaymentStatus;
use App\Models\EventAttendee;
use App\Models\OrganizerPayout;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class EventPerformanceStats extends BaseWidget
{
    protected static ?string $pollingInterval = '15m';
    protected static ?int $sort = -2;
    public ?Event $event = null;

    // public function mount(?int $eventId = null)
    // {
    //     if ($eventId) {
    //         $this->event = Event::find($eventId);
    //     }
    // }

    protected function getStats(): array
    {
        $user = auth()->user();

        $totalRevenue = Order::where('payment_status', PaymentStatus::Paid)
            ->sum('platform_fee');

        $totalUserCount = User::count();

        $totalEventCount = Event::count();

        $totalPendingPayouts = OrganizerPayout::where('status', 'pending')->count();
        return [
            Stat::make('Platform Revenue', '$ ' . number_format($totalRevenue, 2))
                ->description('Platform fees from paid orders')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
                
            Stat::make('Total Users', number_format($totalUserCount))
                ->description('Registered platform users')
                ->descriptionIcon('heroicon-o-users')
                ->chart([2, 4, 6, 8, 10, 12, 14])
                ->color('primary'),
                
            Stat::make('Total Events', number_format($totalEventCount))
                ->description('Published events')
                ->descriptionIcon('heroicon-o-calendar')
                ->chart([3, 5, 7, 12, 11, 10, 15])
                ->color('primary'),
                
            Stat::make('Pending Payouts', number_format($totalPendingPayouts))
                ->description('Awaiting processing')
                ->descriptionIcon('heroicon-o-banknotes')
                ->chart([15, 14, 13, 12, 11, 10, 9])
                ->color($totalPendingPayouts > 10 ? 'danger' : ($totalPendingPayouts > 5 ? 'warning' : 'success')),
        ];
    }
}