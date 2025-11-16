<x-filament-panels::page>
    <div class="w-1/2">
        <a href="{{ url("/events") }}" target="_blank" class="rounded-lg bg-primary-600 px-4 py-2 inline-flex items-center text-sm font-medium text-white hover:text-white">
            <x-heroicon-o-eye class="h-5 w-5 mr-1" />
            {{ __('View Event Page') }}
        </a>
    </div>
    
   
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full bg-primary-50 p-3">
                    <x-heroicon-o-ticket class="h-6 w-6 text-primary-500" />
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">My Tickets</p>
                    <h3 class="text-2xl font-semibold">{{ $ticketCount }}</h3>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full p-3" style="background-color: rgb(236, 252, 236);">
                    <x-heroicon-o-currency-dollar class="h-6 w-6" style="color: rgb(131, 215, 5)"/>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Spent</p>
                    <h3 class="text-2xl font-semibold">${{ number_format($totalSpent, 2) }}</h3>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full p-3" style="background-color: rgb(250, 240, 220)">
                    <x-heroicon-o-calendar class="h-6 w-6" style="color: rgb(231, 152, 7)"/>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Upcoming Events</p>
                    <h3 class="text-2xl font-semibold">{{ $upcomingEvents->count() }}</h3>
                </div>
            </div>
        </x-filament::section>
        
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="rounded-full p-3" style="background-color: rgb(248, 217, 217)">
                    <x-heroicon-o-clock class="h-6 w-6 text-gray-500"  style="color: rgb(225, 12, 12)"/>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Past Events</p>
                    <h3 class="text-2xl font-semibold">{{ $pastEvents->count() }}</h3>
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
                                    @elseif($transaction->type === 'refund')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Refund
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($transaction->type === 'purchase')
                                        <span class="text-green-600">+${{ number_format($transaction->amount, 2) }}</span>
                                    @elseif($transaction->type === 'payout')
                                        <span class="text-blue-600">-${{ number_format($transaction->amount, 2) }}</span>
                                    @elseif($transaction->type === 'refund')
                                        <span class="text-red-600">-${{ number_format($transaction->amount, 2) }}</span>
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

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Upcoming Events</x-slot>
            
            @if ($upcomingEvents->count() > 0)
                <div class="space-y-4">
                    @foreach ($upcomingEvents as $event)
                        <div class="relative overflow-hidden rounded-lg border border-gray-200 p-4">
                            <div class="flex items-center">
                                @if ($event->banner)
                                    <img src="{{ Storage::url($event->banner) }}" alt="{{ $event->title }}" class="mr-4 h-16 w-16 rounded-lg object-cover" />
                                @else
                                    <div class="mr-4 flex h-16 w-16 items-center justify-center rounded-lg bg-gray-100">
                                        <x-heroicon-o-photo class="h-8 w-8 text-gray-400" />
                                    </div>
                                @endif
                                
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $event->title }}</h3>
                                    <p class="text-sm text-gray-500">{{ $event->start_date->format('M d, Y - h:i A') }}</p>
                                    <p class="text-sm text-gray-500">{{ $event->location }}</p>
                                </div>
                                
                                
                                <a href="{{ route('events.show', $event) }}" class="rounded-lg border border-primary-500 bg-white px-3 py-1 text-sm font-medium text-primary-600 transition hover:bg-primary-50">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <x-heroicon-o-calendar-days class="h-12 w-12 text-gray-400" />
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No upcoming events</h3>
                    <p class="mt-1 text-sm text-gray-500">Browse events to find something interesting!</p>
                    {{-- {{ route('filament.admin.resources.events.index') }} --}}
                    <a href="{{ url('/events') }}" target="_blank" class="mt-4 rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-primary-700">
                        Browse Events
                    </a>
                </div>
            @endif
        </x-filament::section>
        
        <x-filament::section>
            <x-slot name="heading">
                {{ __('My Event Tickets') }}
            </x-slot>
        
            <x-slot name="description">
                {{ __('View and manage all your event tickets.') }}
            </x-slot>

              
            
            @if($ticketsByEvent->isEmpty())
                <div class="flex justify-center items-center p-4 rounded-lg bg-gray-50 dark:bg-gray-800">
                    <div class="text-center">
                        <x-heroicon-o-ticket class="mx-auto h-12 w-12 text-gray-400" />
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">{{ __('No tickets found') }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('You have not purchased any tickets yet.') }}</p>
                        <div class="mt-6">
                            <a href="{{ route('events.index') }}" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                                <x-heroicon-m-arrow-long-right class="-ml-0.5 mr-1.5 h-5 w-5" />
                                {{ __('Browse Events') }}
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($ticketsByEvent as $eventTickets)
                        <div class="overflow-hidden bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
                                <div>
                                    <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">
                                        {{ $eventTickets['event']->title }}
                                    </h3>
                                    <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                                        {{ \Carbon\Carbon::parse($eventTickets['event']->start_date)->format('M d, Y') }}
                                        @if($eventTickets['event']->start_date != $eventTickets['event']->end_date)
                                            - {{ \Carbon\Carbon::parse($eventTickets['event']->end_date)->format('M d, Y') }}
                                        @endif
                                        | {{ $eventTickets['event']->venue }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center rounded-md bg-blue-50 dark:bg-blue-900 px-2 py-1 text-xs font-medium text-blue-700 dark:text-blue-200">
                                        {{ $eventTickets['count'] }} {{ Str::plural('Ticket', $eventTickets['count']) }}
                                    </span>
                                </div>
                            </div>
                            <div class="border-t border-gray-200 dark:border-gray-600">
                                <dl>
                                    @foreach($eventTickets['tickets'] as $ticket)
                                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 {{ !$loop->last ? 'border-b border-gray-200 dark:border-gray-600' : '' }}">
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                                {{ $ticket['ticket_name'] }}
                                            </dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 sm:col-span-1 sm:mt-0">
                                                <span class="inline-flex items-center rounded-md 
                                                    @if($ticket['check_in_status'] === 'checked-in')
                                                        bg-green-50 dark:bg-green-900 text-green-700 dark:text-green-200
                                                    @elseif($ticket['check_in_status'] === 'no_show')
                                                        bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-200
                                                    @elseif($ticket['check_in_status'] === 'cancelled')
                                                        bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200
                                                    @else
                                                        bg-yellow-50 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-200
                                                    @endif
                                                px-2 py-1 text-xs font-medium">
                                                    {{ ucfirst(str_replace('_', ' ', $ticket['check_in_status'])) }}
                                                </span>
                                            </dd>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 sm:col-span-1 sm:mt-0 flex space-x-2 justify-end">
                                                @if($ticket['ticket_pdf'])
                                                    <a href="{{ url('/tickets') }}" target="_blank" class="inline-flex items-center text-sm font-medium text-primary-600 hover:text-primary-500">
                                                        <x-heroicon-o-document-text class="h-5 w-5 mr-1" />
                                                        {{ __('View Ticket') }}
                                                    </a>
                                                    {{-- <a href="{{ Storage::url($ticket['ticket_pdf']) }}" target="_blank" class="inline-flex items-center text-sm font-medium text-primary-600 hover:text-primary-500">
                                                        <x-heroicon-o-document-text class="h-5 w-5 mr-1" />
                                                        {{ __('View Ticket') }}
                                                    </a> --}}
                                                @endif
                                                
                                                @if($ticket['qr_code'])
                                                    <a href="{{ Storage::url($ticket['qr_code']) }}" target="_blank" class="inline-flex items-center text-sm font-medium text-primary-600 hover:text-primary-500">
                                                        <x-heroicon-o-qr-code class="h-5 w-5 mr-1" />
                                                        {{ __('QR Code') }}
                                                    </a>
                                                @endif
                                            </dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>