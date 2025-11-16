<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\User;
use App\Models\Order;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class TopHostsWidget extends BaseWidget
{
    protected static ?int $sort = -2;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Top Hosts';

    protected function getTableQuery(): Builder
    {
        return User::query()
            // ->role('organizer')
            ->where('users.function', 'admin')

            ->select([
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(DISTINCT events.id) as event_count'),
                DB::raw('SUM(orders.total_amount) as total_revenue'),
                DB::raw('SUM(orders.host_earning) as total_earnings'),
                DB::raw('COUNT(DISTINCT orders.id) as order_count'),
            ])
            ->leftJoin('events', 'users.id', '=', 'events.organizer_id')
            ->leftJoin('orders', function ($join) {
                $join->on('events.id', '=', 'orders.event_id')
                    ->where('orders.payment_status', '=', 'paid');
            })
            ->groupBy('users.id', 'users.name', 'users.email')
            ->havingRaw('COUNT(DISTINCT events.id) > 0')
            ->orderBy('total_revenue', 'desc');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')
                ->label('Host Name')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('email')
                ->label('Email')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('event_count')
                ->label('Events')
                ->sortable()
                ->alignCenter(),

            Tables\Columns\TextColumn::make('order_count')
                ->label('Orders')
                ->sortable()
                ->alignCenter(),

            Tables\Columns\TextColumn::make('total_revenue')
                ->label('Revenue')
                ->money('USD')
                ->sortable()
                ->alignRight(),

            Tables\Columns\TextColumn::make('total_earnings')
                ->label('Earnings')
                ->money('USD')
                ->sortable()
                ->alignRight(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view')
                ->label('View Details')
                ->url(fn (User $record) => route('filament.admin.resources.host-profiles.dashboard', $record->hostProfile->id))
                ->icon('heroicon-o-eye')
                ->color('primary'),
        ];
    }

    // protected function getTableFilters(): array
    // {
    //     return [
    //         Tables\Filters\Filter::make('high_performers')
    //             ->label('High Performers')
    //             ->query(fn (Builder $query) => $query->having('total_revenue', '>=', 5000)),

    //         Tables\Filters\Filter::make('top_rated')
    //             ->label('Top Rated')
    //             ->query(fn (Builder $query) => $query->having('avg_rating', '>=', 4.5)),
    //     ];
    // }

    protected function getTablePaginationPageOptions(): array
    {
        return [5, 10, 25, 50];
    }
}
