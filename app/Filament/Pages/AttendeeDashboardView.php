<?php

namespace App\Filament\Pages;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Filament\Pages\Page;
use App\Models\OrderItem;
use App\Enums\PaymentStatus;
use App\Models\EventAttendee;
use App\Enums\TransactionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Support\Facades\FilamentView;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AttendeeDashboardView extends Page
{
    protected static ?string $navigationLabel = 'Dashboard';
    
    protected static string $view = 'filament.pages.attendee-dashboard-view';
    
    protected static ?int $navigationSort = -2;
    
    protected static ?string $navigationIcon = 'heroicon-o-home';

    public function getTitle(): string
    {
        return "Attendee Dashboard";
    }

    public function getSubheading(): string
    {
        return "Welcome, " . auth()->user()->name;
    }
    
    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()->isAttendee();
    }
    
    public function mount(): void
    {
        // Redirect if not an attendee
        // if (!Auth::user()->isAttendee()) {
        //     redirect()->to(Dashboard::getUrl());
        // }

        if (!Auth::user()->isAttendee() && auth()->user()->isAdmin()) {

            redirect()->route('filament.admin.pages.dashboard');

        }elseif (!Auth::user()->isAttendee() && auth()->user()->isHost()) {     

            redirect()->route('filament.admin.pages.host-dashboard');
            
        }
    }
    
    public function getUpcomingEvents()
    {
        $currentDate = now();
    
        return Event::where('start_date', '>=', $currentDate)
            ->where('status', 'published')
            ->whereHas('attendees', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderBy('start_date', 'asc')
            ->with(['category', 'organizer'])
            ->get();
    }
    
    public function getPastEvents()
    {
        $currentDate = now();
    
        return Event::where('end_date', '<', $currentDate)
            ->whereHas('attendees', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderBy('end_date', 'desc')
            ->with(['category', 'organizer'])
            ->get();
    }
    
    public function getTicketCount()
    {
        // return Ticket::where('user_id', Auth::id())->count();
        return OrderItem::whereHas('order', function ($query) {
                $query->where('user_id', auth()->id())
                    ->where('payment_status', PaymentStatus::Paid);
            })
            ->sum('quantity');
    }
    
    public function getTotalSpent()
    {
        return Order::where('user_id', Auth::id())
            ->where('payment_status', PaymentStatus::Paid)
            ->sum('total_amount');
    }

    public function getTicketsByEvent()
    {
        return EventAttendee::where('user_id', auth()->id())
            ->with(['event', 'ticket'])
            ->get()
            ->groupBy('event_id')
            ->map(function ($attendees, $eventId) {
                $event = $attendees->first()->event;
                return [
                    'event' => $event,
                    'tickets' => $attendees->map(function ($attendee) {
                        return [
                            'id' => $attendee->id,
                            'ticket_name' => $attendee->ticket->name ?? 'N/A',
                            'ticket_id' => $attendee->ticket_id,
                            'status' => $attendee->status,
                            'check_in_status' => $attendee->check_in_code,
                            'check_in_time' => $attendee->check_in_time,
                            'qr_code' => $attendee->qr_code_path,
                            'ticket_pdf' => $attendee->ticket_pdf_path,
                        ];
                    })->values(),
                    'count' => $attendees->count()
                ];
            })->values();
    }
    
    public function getViewData(): array
    {
        $user = auth()->user();
        // NEW: Get recent transactions
        $recentTransactions = DB::table('transactions')
            ->where('user_id', $user->id)
            ->where(function($query)  {
                $query->where('type', TransactionType::Purchase);
                    // ->orWhereIn('order_id', function($subquery) use ($eventsIds) {
                    //     $subquery->select('id')
                    //         ->from('orders')
                    //         ->whereIn('event_id', $eventsIds);
                    // });
            })
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return [
            'upcomingEvents' => $this->getUpcomingEvents(),
            'pastEvents' => $this->getPastEvents(),
            'ticketCount' => $this->getTicketCount(),
            'totalSpent' => $this->getTotalSpent(),
            'ticketsByEvent' => $this->getTicketsByEvent(),
            'recentTransactions' => $recentTransactions,
        ];
    }
}