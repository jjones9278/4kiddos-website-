<x-filament-panels::page>
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
            <x-heroicon-o-user-plus class="w-16 h-16 mx-auto text-primary-500 mb-4" />
            
            <h1 class="text-2xl font-bold mb-2">Become an Event Host</h1>
            <p class="text-gray-600">
                Join our community of event creators and start selling tickets to your events.
            </p>
        </div>
        
        <x-filament::section>
            <h2 class="text-xl font-bold mb-6">Host Application</h2>
            
            <form wire:submit.prevent="submit">
                {{ $this->form }}
                
                <div class="mt-6">
                    <x-filament::button type="submit">
                        Submit Application
                    </x-filament::button>
                </div>
            </form>
        </x-filament::section>
    </div>
</x-filament-panels::page>