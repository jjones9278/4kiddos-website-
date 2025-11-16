<x-filament-panels::page>
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-8">
            <x-heroicon-o-clock class="w-16 h-16 mx-auto text-primary-500 mb-4" />
            
            <h1 class="text-2xl font-bold mb-2">Your Host Application is {{ ucfirst($status) }}</h1>
            
            @if($status === 'pending')
                <p class="text-gray-600">
                    Thank you for applying to become a host on EventHub. Our team is currently reviewing your application.
                    This process typically takes 1-2 business days.
                </p>
            @elseif($status === 'rejected')
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 my-4">
                    <h2 class="text-lg font-semibold text-red-700 mb-2">Application Not Approved</h2>
                    <p class="text-red-600">{{ $rejectionReason }}</p>
                </div>
                <p class="text-gray-600 mt-4">
                    You can update your application with the requested information and submit again.
                </p>
            @endif
        </div>
        
        <x-filament::section>
            <h2 class="text-xl font-bold mb-4">Application Details</h2>
            
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Submitted</h3>
                    <p>{{ $submittedAt->format('F j, Y \a\t g:i A') }}</p>
                </div>
                
                @if($status === 'rejected')
                    <div class="mt-6">
                        <x-filament::button tag="a" href="{{ route('filament.admin.pages.become-host') }}">
                            Update Application
                        </x-filament::button>
                    </div>
                @endif
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>