<x-filament::widget class="filament-account-widget">
    <x-filament::section>
        <x-slot name="heading">
            Organizer Balance & Payouts
        </x-slot>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-lg bg-white p-4 shadow">
                <h3 class="text-sm font-medium text-gray-500">Total Revenue</h3>
                <p class="mt-2 text-2xl font-bold text-gray-900">${{ ($totalRevenue) }}</p>
            </div>
            
            <div class="rounded-lg bg-white p-4 shadow">
                <h3 class="text-sm font-medium text-gray-500">Platform Fee</h3>
                <p class="mt-2 text-2xl font-bold text-gray-900">${{ ($platformFee) }}</p>
            </div>
            
            <div class="rounded-lg bg-white p-4 shadow">
                <h3 class="text-sm font-medium text-gray-500">Organizer Share</h3>
                <p class="mt-2 text-2xl font-bold text-gray-900">${{ ($organizerShare) }}</p>
            </div>
            
            <div class="rounded-lg bg-white p-4 shadow">
                <h3 class="text-sm font-medium text-gray-500">Total Paid</h3>
                <p class="mt-2 text-2xl font-bold text-gray-900">${{ ($totalPaid) }}</p>
            </div>
            
            <div class="rounded-lg bg-white p-4 shadow">
                <h3 class="text-sm font-medium text-gray-500">Remaining Balance</h3>
                <p class="mt-2 text-2xl font-bold text-primary-600">${{ ($remainingBalance) }}</p>
            </div>
        </div>

        <div class="mt-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Recent Payouts</h3>
            
            @if($payoutHistory->isEmpty())
                <div class="mt-4 rounded-md bg-gray-50 p-6 text-center">
                    <p class="text-sm text-gray-500">No payout history found</p>
                </div>
            @else
                <div class="mt-4 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Date</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Amount</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Method</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Transaction ID</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($payoutHistory as $payout)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                        {{ $payout->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ ($payout->amount) }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 
                                            {{ $payout->status === 'paid' ? 'bg-green-100 text-green-800' : 
                                              ($payout->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($payout->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $payout->payment_method ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $payout->transaction_id ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament::widget>