<x-filament-panels::page>
    <div class="mb-6">
        <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
                @if($host->hostProfile && $host->hostProfile->profile_image)
                    <img src="{{ Storage::url($host->hostProfile->profile_image) }}" alt="{{ $host->name }}" 
                        class="h-16 w-16 rounded-full object-cover border-2 border-primary-500">
                @else
                    <div class="h-16 w-16 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xl font-bold">
                        {{ substr($host->name, 0, 1) }}
                    </div>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-bold">{{ $host->hostProfile->business_name }}</h1>
                <p class="text-gray-600">{{ $host->name }} · Host since {{ $host->hostProfile->created_at->format('F Y') }}</p>
                <div class="mt-1">
                    {{-- @if($isStripeConnected)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                <circle cx="4" cy="4" r="3" />
                            </svg>
                            Stripe Connected
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-yellow-400" fill="currentColor" viewBox="0 0 8 8">
                                <circle cx="4" cy="4" r="3" />
                            </svg>
                            Stripe Not Connected
                        </span>
                    @endif --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4 mb-6">
        <x-filament::section>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-base font-bold tracking-tight">Total Events</h2>
                    <p class="text-3xl font-semibold">{{ number_format($totalEvents) }}</p>
                </div>
                <div class="bg-primary-100 p-3 rounded-full">
                    {{-- <x-heroicon-o-currency-dollar class="w-6 h-6 text-primary-600" /> --}}
                    <x-heroicon-o-calendar class="w-8 h-8 text-primary-500" />
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-base font-bold tracking-tight">Active Events</h2>
                    <p class="text-3xl font-semibold">{{ number_format($activeEvents) }}</p>
                </div>
                <div class="p-3 rounded-full" style="background-color: rgb(236, 252, 236);">
                    <x-heroicon-o-bolt class="w-8 h-8" style="color: rgb(131, 215, 5)" />
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-base font-bold tracking-tight">Tickets Sold</h2>
                    <p class="text-3xl font-semibold">{{ number_format($totalTicketsSold) }}</p>
                </div>
                <div class="p-3 rounded-full"  style="background-color: rgb(250, 240, 220)">
                    <x-heroicon-o-ticket class="w-8 h-8" style="color: rgb(231, 152, 7)"/>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-base font-bold tracking-tight">Total Earnings</h2>
                    <p class="text-3xl font-semibold">${{ number_format($totalEarnings, 2) }}</p>
                </div>
                <div class="p-3 rounded-full" style="background-color: rgb(236, 252, 236);">
                    <x-heroicon-o-currency-dollar class="w-8 h-8" style="color: rgb(131, 215, 5)" />
                </div>
            </div>
        </x-filament::section>
    </div>

    <!-- NEW: Transactions History -->
    <x-filament::section class="mt-6">
        <h2 class="text-xl font-bold mb-4">Recent Transactions</h2>
        @if($recentTransactions->isEmpty())
            <p class="text-gray-500">No transactions yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2">Date</th>
                            <th class="px-4 py-2">Type</th>
                            <th class="px-4 py-2">Amount</th>
                            <th class="px-4 py-2">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($recentTransactions as $transaction)
                            <tr>
                                <td class="px-4 py-3">{{ \Carbon\Carbon::parse($transaction->created_at)->format('M j, Y') }}</td>
                                <td class="px-4 py-3">
                                    @if($transaction->type === 'purchase')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Purchase
                                        </span>
                                    @elseif($transaction->type === 'payout')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Payout
                                        </span>
                                    @elseif($transaction->type === 'earning')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Earning
                                        </span>
                                    @elseif($transaction->type === 'refund')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Refund
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($transaction->type === 'purchase')
                                        <span class="text-green-600">+${{ number_format($transaction->amount, 2) }}</span>
                                    @elseif($transaction->type === 'earning')
                                        <span class="text-green-800">+${{ number_format($transaction->amount, 2) }}</span>
                                    @elseif($transaction->type === 'payout')
                                        <span class="text-blue-600" style="color: blue">-${{ number_format($transaction->amount, 2) }}</span>
                                    @elseif($transaction->type === 'refund')
                                        <span class="text-red-600" style="color: red">-${{ number_format($transaction->amount, 2) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $transaction->note }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-right">
                {{-- {{ route('filament.admin.resources.transactions.index') }} --}}
                {{-- <a href="#" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                    View All Transactions
                </a> --}}
            </div>
        @endif
    </x-filament::section>

    <!-- NEW: Monthly Sales Chart -->
    {{-- <x-filament::section class="mt-6">
        <h2 class="text-xl font-bold mb-4">Monthly Earnings</h2>
        <div class="w-full" x-data="{
            monthlySales: {{ json_encode($monthlySales) }},
            init() {
                const options = {
                    series: [{
                        name: 'Earnings',
                        type: 'area',
                        data: this.monthlySales.map(item => parseFloat(item.earnings) || 0)
                    }, {
                        name: 'Orders',
                        type: 'line',
                        data: this.monthlySales.map(item => parseInt(item.orders) || 0)
                    }],
                    chart: {
                        height: 300,
                        type: 'line',
                        toolbar: {
                            show: false
                        },
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 800
                        }
                    },
                    stroke: {
                        curve: 'smooth',
                        width: [3, 2]
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.2,
                            stops: [0, 90, 100]
                        }
                    },
                    colors: ['#10b981', '#6366f1'],
                    xaxis: {
                        categories: this.monthlySales.map(item => item.month),
                        labels: {
                            show: true,
                            rotate: -45,
                            rotateAlways: false
                        }
                    },
                    yaxis: [
                        {
                            title: {
                                text: 'Earnings ($)'
                            },
                            min: 0,
                            forceNiceScale: true
                        },
                        {
                            opposite: true,
                            title: {
                                text: 'Orders'
                            },
                            min: 0,
                            forceNiceScale: true
                        }
                    ],
                    tooltip: {
                        shared: true,
                        intersect: false,
                        followCursor: true
                    },
                    legend: {
                        position: 'top'
                    },
                    dataLabels: {
                        enabled: false
                    }
                };
                
                this.$nextTick(() => {
                    const chart = new ApexCharts(this.$refs.chart, options);
                    chart.render();
                });
            }
        }">
            <div x-ref="chart" class="w-full h-[300px]"></div>
            @pushOnce('scripts')
                <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
            @endPushOnce
        </div>
    </x-filament::section> --}}

    
    <!-- Wallet Balance -->
    <x-filament::section class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">Wallet Balance</h2>
                <p class="text-gray-600 text-sm">Available for payout</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-semibold">${{ number_format($walletBalance, 2) }}</p>
                <a href="{{url('/admin/organizer-payouts/create')}}" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                    Request Payout
                </a>
            </div>
        </div>
    </x-filament::section>

    
    
    <!-- Top Events and Recent Orders -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mb-6">
        <x-filament::section>
            <h2 class="text-xl font-bold mb-4">Top Performing Events</h2>
            @if($topEvents->isEmpty())
                <p class="text-gray-500">No event data available.</p>
            @else
                <ul class="divide-y">
                    @foreach($topEvents as $order)
                        <li class="py-3">
                            <div class="flex justify-between">
                                <div>
                                    <p class="font-medium">{{ $order->event->title }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->ticket_count }} tickets sold</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium">${{ number_format($order->total_earnings, 2) }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-filament::section>

        
    
        <x-filament::section>
            <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
            @if($recentOrders->isEmpty())
                <p class="text-gray-500">No orders yet.</p>
            @else
                <ul class="divide-y">
                    @foreach($recentOrders as $order)
                        <li class="py-3">
                            <div class="flex justify-between">
                                <div>
                                    <p class="font-medium">{{ $order->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->event->title }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium">${{ number_format($order->host_earning, 2) }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('M j, Y') }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-filament::section>
    </div>

    <!-- NEW: Ticket Sales Breakdown -->
    <div class="grid grid-cols-1 gap-6 mt-6 md:grid-cols-2">
        <x-filament::section>
            <h2 class="text-xl font-bold mb-4">Top Performing Events</h2>
            @if($ticketSalesByEvent->isEmpty())
                <p class="text-gray-500">No ticket sales data available yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-2">Event</th>
                                <th class="px-4 py-2 text-right">Orders</th>
                                <th class="px-4 py-2 text-right">Sales</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($ticketSalesByEvent as $eventSale)
                                <tr>
                                    <td class="px-4 py-3">{{ $eventSale->event->title }}</td>
                                    <td class="px-4 py-3 text-right">{{ number_format($eventSale->order_count) }}</td>
                                    <td class="px-4 py-3 text-right">${{ number_format($eventSale->total_sales, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-filament::section>
        
        <x-filament::section>
            <h2 class="text-xl font-bold mb-4">Sales by Ticket Type</h2>
            @if($ticketSalesByType->isEmpty())
                <p class="text-gray-500">No ticket type data available yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-2">Ticket Type</th>
                                <th class="px-4 py-2 text-right">Quantity</th>
                                <th class="px-4 py-2 text-right">Sold</th>
                                <th class="px-4 py-2 text-right">Sales</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($ticketSalesByType as $typeSale)
                                <tr>
                                    <td class="px-4 py-3">{{ $typeSale->name }}</td>
                                    <td class="px-4 py-3 text-right">{{ number_format($typeSale->quantity) }}</td>
                                    <td class="px-4 py-3 text-right">{{ number_format($typeSale->sold) }}</td>
                                    <td class="px-4 py-3 text-right">${{ number_format($typeSale->total_sales, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Ticket Type Distribution Chart -->
                <div class="mt-4" x-data="{
                    ticketTypes: {{ json_encode($ticketSalesByType) }},
                    init() {
                        const chart = new ApexCharts(this.$refs.pieChart, {
                            series: this.ticketTypes.map(item => item.sold),
                            chart: {
                                height: 200,
                                type: 'donut',
                                toolbar: {
                                    show: false
                                }
                            },
                            labels: this.ticketTypes.map(item => item.name),
                            colors: ['#10b981', '#6366f1', '#f59e0b', '#ef4444', '#8b5cf6'],
                            legend: {
                                position: 'bottom'
                            },
                            dataLabels: {
                                enabled: false
                            }
                        });
                        chart.render();
                    }
                }">
                    <div x-ref="pieChart"></div>
                </div>
            @endif
        </x-filament::section>
    </div>
    
    <!-- Upcoming Events -->
    <x-filament::section class="mb-6">
        <h2 class="text-xl font-bold mb-4">Upcoming Events</h2>
        @if($upcomingEvents->isEmpty())
            <p class="text-gray-500">No upcoming events.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($upcomingEvents as $event)
                    <div class="border rounded-lg overflow-hidden shadow-sm">
                        @if($event->banner)
                            <img src="{{ Storage::url($event->banner) }}" alt="{{ $event->title }}" class="w-full h-32 object-cover">
                        @else
                            <div class="w-full h-32 bg-gray-200 flex items-center justify-center text-gray-400">
                                <x-heroicon-o-photo class="w-8 h-8" />
                            </div>
                        @endif
                        <div class="p-4">
                            <h3 class="font-bold">{{ $event->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $event->start_date->format('M j, Y g:i A') }}</p>
                            <p class="text-sm text-gray-600">{{ $event->location }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>
    
    <!-- Monthly Earnings Chart -->
    <x-filament::section>
        <h2 class="text-xl font-bold mb-4">Monthly Earnings (Last 6 Months)</h2>
        @if($monthlyEarnings->isEmpty())
            <p class="text-gray-500">No earnings data available.</p>
        @else
            <div class="h-64">
                <canvas id="earningsChart"></canvas>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const ctx = document.getElementById('earningsChart').getContext('2d');
                    
                    const earningsData = @json($monthlyEarnings);
                    
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: earningsData.map(item => item.month),
                            datasets: [{
                                label: 'Monthly Earnings ($)',
                                data: earningsData.map(item => item.earnings),
                                backgroundColor: '#10B981',
                                borderColor: '#10B981',
                                borderWidth: 1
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
                                legend: {
                                    display: false
                                }
                            }
                        }
                    });
                });
            </script>
        @endif
    </x-filament::section>
</x-filament-panels::page>