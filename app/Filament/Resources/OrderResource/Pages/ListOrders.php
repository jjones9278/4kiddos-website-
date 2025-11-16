<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Enums\PaymentStatus;
use App\Filament\Resources\OrderResource;
use App\Filament\Resources\OrderResource\Widgets\OrdersStatsWidget;
use App\Models\Order;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

// class ListOrders extends ListRecords
// {
//     protected static string $resource = OrderResource::class;

//     protected function getHeaderActions(): array
//     {
//         return [
//             // Actions\CreateAction::make(),
//         ];
//     }

//     protected function getHeaderWidgets(): array
//     {
//         return [
//             OrdersStatsWidget::class,
//         ];
//     }

//     public function getTabs(): array
//     {
//         return [
//             'all' => Tab::make('All Orders')
//                 ->badge(Order::count())
//                 ->icon('heroicon-o-shopping-cart'),
//             'pending' => Tab::make('Pending')
//                 ->badge(Order::where('payment_status', 'pending')->count())
//                 ->icon('heroicon-o-clock')
//                 ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_status', 'pending')),
//             'paid' => Tab::make('Paid')
//                 ->badge(Order::where('payment_status', 'paid')->count())
//                 ->icon('heroicon-o-check-circle')
//                 ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_status', 'paid')),
//             'cancelled' => Tab::make('Cancelled')
//                 ->badge(Order::where('payment_status', 'cancelled')->count())
//                 ->icon('heroicon-o-x-circle')
//                 ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_status', 'cancelled')),
//             'this_week' => Tab::make('This Week')
//                 ->badge(Order::where('created_at', '>=', now()->startOfWeek())->count())
//                 ->icon('heroicon-o-calendar')
//                 ->modifyQueryUsing(fn (Builder $query) => $query->where('created_at', '>=', now()->startOfWeek())),
//         ];
//     }
// }

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            OrdersStatsWidget::class,
        ];
    }

    protected function getTableQuery(): Builder
{
    $query = parent::getTableQuery();
    
    $user = auth()->user();
    
    if (!$user->can('view_all_orders')) {
        // For event organizers
        if ($user->can('manage_events')) {
            $query->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereHas('event', function($eventQuery) use ($user) {
                      $eventQuery->where('organizer_id', $user->id);
                  });
            });
        } else {
            // Regular users see only their orders
            $query->where('user_id', $user->id);
        }
    }
    
    return $query;
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Orders')
                ->badge(fn () => $this->getTableQuery()->count())
                ->icon('heroicon-o-shopping-cart'),
            'pending' => Tab::make('Pending')
                ->badge(fn () => $this->getTableQuery()->where('payment_status', PaymentStatus::Pending)->count())
                ->icon('heroicon-o-clock')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_status', PaymentStatus::Pending)),
            'paid' => Tab::make('Paid')
                ->badge(fn () => $this->getTableQuery()->where('payment_status', PaymentStatus::Paid)->count())
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_status', PaymentStatus::Paid)),
            'refunded' => Tab::make('Refunded')
                ->badge(fn () => $this->getTableQuery()->where('payment_status', PaymentStatus::Refunded)->count())
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_status', PaymentStatus::Refunded)),
            'this_week' => Tab::make('This Week')
                ->badge(fn () => $this->getTableQuery()->where('created_at', '>=', now()->startOfWeek())->count())
                ->icon('heroicon-o-calendar')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('created_at', '>=', now()->startOfWeek())),
        ];
    }
    }