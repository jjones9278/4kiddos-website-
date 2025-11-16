<x-filament-panels::page>
    <x-filament::card>
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-bold">Wallet Details</h2>
                <p class="text-sm text-gray-500">User: {{ $record->user->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Current Balance:</p>
                <p class="text-2xl font-bold" style="color: rgb(84, 138, 3)">${{ number_format($record->balance, 2) }}</p>
            </div>
        </div>
    </x-filament::card>

    <div class="mt-4">
        <h3 class="text-lg font-medium mb-2">Transaction History</h3>
        {{ $this->table }}
    </div>
</x-filament-panels::page>
