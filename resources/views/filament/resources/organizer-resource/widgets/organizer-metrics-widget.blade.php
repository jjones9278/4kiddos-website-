<x-filament::widget class="filament-widgets-chart-widget">
    <x-filament::section>
        <x-slot name="heading">
            Organizer Performance Metrics
        </x-slot>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <!-- Events metrics -->
            <div class="rounded-xl bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Events</h3>
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <p class="text-sm text-gray-500">Total Events</p>
                        <p class="text-3xl font-semibold text-primary-600">{{ $totalEvents }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Published</p>
                        <p class="text-3xl font-semibold text-success-600">{{ $publishedEvents }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Upcoming</p>
                        <p class="text-3xl font-semibold text-info-600">{{ $upcomingEvents }}</p>
                    </div>
                </div>
            </div>

            <!-- Attendees metrics -->
            <div class="rounded-xl bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Attendees</h3>
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <p class="text-sm text-gray-500">Total Attendees</p>
                        <p class="text-3xl font-semibold text-primary-600">{{ $totalAttendees }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Checked In</p>
                        <p class="text-3xl font-semibold text-success-600">{{ $checkedInAttendees }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Check-in Rate</p>
                        <p class="text-3xl font-semibold text-info-600">{{ $checkInRate }}%</p>
                    </div>
                </div>
            </div>

            <!-- Revenue metrics -->
            <div class="rounded-xl bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Revenue</h3>
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <p class="text-sm text-gray-500">Total Revenue</p>
                        <p class="text-3xl font-semibold text-primary-600">${{ ($totalRevenue) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">This Month</p>
                        <p class="text-3xl font-semibold text-success-600">${{ ($monthlyRevenue) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 mt-6 lg:grid-cols-2">
           
            

            <!-- Top 5 Events by Revenue -->
            <div class="rounded-xl bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Top Events by Revenue</h3>
                <div class="mt-4 space-y-3">
                    @forelse($revenueByEvent as $event)
                        <div class="flex items-center justify-between">
                            <span class="truncate max-w-xs">{{ $event['name'] }}</span>
                            <span class="font-medium text-primary-600">${{ ($event['revenue']) }}</span>
                        </div>
                        <div class="h-2 bg-gray-200 rounded-full">
                            <div class="h-2 bg-primary-600 rounded-full" style="width: {{ ($event['revenue'] / $revenueByEvent->max('revenue')) * 100 }}%"></div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">No revenue data available</p>
                    @endforelse
                </div>
            </div>

            <!-- Top 5 Events by Attendees -->
            <div class="rounded-xl bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Top Events by Attendees</h3>
                <div class="mt-4 space-y-3">
                    @forelse($attendeesByEvent as $event)
                        <div class="flex items-center justify-between">
                            <span class="truncate max-w-xs">{{ $event['name'] }}</span>
                            <span class="font-medium text-info-600">{{ number_format($event['attendees']) }}</span>
                        </div>
                        <div class="h-2 bg-gray-200 rounded-full">
                            <div class="h-2 bg-info-600 rounded-full" style="width: {{ ($event['attendees'] / $attendeesByEvent->max('attendees')) * 100 }}%"></div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">No attendee data available</p>
                    @endforelse
                </div>
            </div>
        </div>

    </x-filament::section>
</x-filament::widget>