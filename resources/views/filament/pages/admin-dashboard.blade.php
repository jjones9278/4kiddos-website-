<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        <a href="{{ url("/events") }}" target="_blank" class="rounded-lg bg-primary-600 px-4 py-2 inline-flex items-center text-sm font-medium text-white hover:text-white">
            <x-heroicon-o-eye class="h-5 w-5 mr-1" />
            {{ __('View Event Page') }}
        </a>

        <a href="{{ url("/admin/events/create") }}" target="_blank" class="rounded-lg bg-primary-600 px-4 py-2 inline-flex items-center text-sm font-medium text-white hover:text-white">
            <x-heroicon-o-eye class="h-5 w-5 mr-1" />
            {{ __('New Event') }}
        </a>
    </div>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full p-3" style="background-color: rgb(236, 252, 236);">
                    <x-heroicon-o-currency-dollar class="h-6 w-6 text-primary-500" style="color: rgb(131, 215, 5)"/>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Platform Revenue</p>
                    <h3 class="text-2xl font-semibold">${{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full bg-primary-50 p-3">
                    <x-heroicon-o-users class="h-6 w-6 text-primary-500" />
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <h3 class="text-2xl font-semibold">{{ number_format($totalUsers) }}</h3>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full p-3" style="background-color: rgb(250, 240, 220)">
                    <x-heroicon-o-calendar class="h-6 w-6 text-warning-500" style="color: rgb(231, 152, 7)"/>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Events</p>
                    <h3 class="text-2xl font-semibold">{{ number_format($totalEvents) }}</h3>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full p-3" style="background-color: rgb(248, 217, 217)">
                    <x-heroicon-o-banknotes class="h-6 w-6 text-danger-500" style="color: rgb(225, 12, 12)"/>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Pending Payouts</p>
                    <h3 class="text-2xl font-semibold">{{ number_format($pendingPayouts) }}</h3>
                </div>
            </div>
        </x-filament::section>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Revenue Trend (Last 30 Days)</x-slot>
            
            <div class="h-72">
                <canvas id="revenueChart"></canvas>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const ctx = document.getElementById('revenueChart').getContext('2d');
                    
                    const revenueData = @json($revenueByDay);
                    
                    const labels = revenueData.map(item => item.date);
                    const data = revenueData.map(item => item.revenue);
                    
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Platform Revenue',
                                data: data,
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderColor: 'rgba(59, 130, 246, 1)',
                                borderWidth: 2,
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '$' + value;
                                        }
                                    }
                                }
                            },
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return '$' + context.raw;
                                        }
                                    }
                                }
                            }
                        }
                    });
                });
            </script>
        </x-filament::section>
        
        <x-filament::section>
            <x-slot name="heading">Pending Payouts</x-slot>
            <x-slot name="headerEnd">
                <a href="{{ route('filament.admin.resources.organizer-payouts.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">
                    View All
                </a>
            </x-slot>
            
            @php
                $pendingPayoutsData = App\Models\OrganizerPayout::where('status', 'pending')
                    ->with('organizer')
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp
            
            @if ($pendingPayoutsData->count() > 0)
                <div class="space-y-3">
                    @foreach ($pendingPayoutsData as $payout)
                        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-3">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $payout->organizer->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $payout->method }}</p>
                                <p class="text-xs text-gray-400">{{ $payout->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900">${{ number_format($payout->amount, 2) }}</p>
                                <a href="{{ route('filament.admin.resources.organizer-payouts.index') }}" class="text-xs font-medium text-primary-600 hover:text-primary-500">
                                    Process →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <x-heroicon-o-check-circle class="h-12 w-12 text-gray-400" />
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No pending payouts</h3>
                    <p class="mt-1 text-sm text-gray-500">All payouts have been processed!</p>
                </div>
            @endif
        </x-filament::section>
    </div>
    
    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Top Hosts</x-slot>
            
            @if ($topHosts->count() > 0)
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Host</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Events</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Earnings</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($topHosts as $host)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 flex-shrink-0 rounded-full bg-gray-100 text-center font-medium text-gray-700 leading-8">
                                                {{ substr($host->name, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-gray-900">{{ $host->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $host->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $host->events_count }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${{ number_format($host->host_orders_sum_host_earning ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <x-heroicon-o-user-group class="h-12 w-12 text-gray-400" />
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No host data available</h3>
                </div>
            @endif
        </x-filament::section>
        
        <x-filament::section>
            <x-slot name="heading">Popular Events</x-slot>
            
            @if ($popularEvents->count() > 0)
                <div class="space-y-3">
                    @foreach ($popularEvents as $event)
                        <div class="flex items-center rounded-lg border border-gray-200 bg-white p-3">
                            @if ($event->banner)
                                <img src="{{ Storage::url($event->banner) }}" alt="{{ $event->title }}" class="mr-3 h-12 w-12 rounded-lg object-cover" />
                            @else
                                <div class="mr-3 flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100">
                                    <x-heroicon-o-photo class="h-6 w-6 text-gray-400" />
                                </div>
                            @endif
                            
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $event->title }}</h4>
                                <p class="text-sm text-gray-500">{{ $event->start_date->format('M d, Y') }}</p>
                            </div>
                            
                            <div class="ml-4 flex flex-col items-end">
                                <div class="rounded-full bg-primary-50 px-2.5 py-0.5 text-xs font-medium text-primary-700">
                                    {{ $event->tickets_count }} {{ Str::plural('ticket', $event->tickets_count) }}
                                </div>
                                <a href="{{ route('filament.admin.resources.events.view', $event) }}" class="mt-1 text-xs font-medium text-primary-600 hover:text-primary-500">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <x-heroicon-o-calendar class="h-12 w-12 text-gray-400" />
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No events available</h3>
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>