@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <a href="{{ route('events.show', $event) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Event
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-indigo-500">
            <h1 class="text-2xl font-bold text-gray-100">Purchase Tickets</h1>
            <p class="text-lg text-gray-100">{{ $event->title }}</p>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 m-6">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <form action="{{ route('tickets.process', $event) }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4">
                <h2 class="text-xl font-bold text-gray-900">Available Tickets</h2>
                
                @foreach($event->tickets as $ticket)
                    <div class="p-4 border rounded-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $ticket->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $ticket->description }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    @if($ticket->quantity > 0)
                                        {{ $ticket->quantity }} remaining
                                    @else
                                        <span class="text-red-500">Sold out</span>
                                    @endif
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900">${{ number_format($ticket->price, 2) }}</p>
                                
                                @if($ticket->quantity > 0)
                                    <div class="mt-2">
                                        <label for="tickets[{{ $ticket->id }}][quantity]" class="sr-only">Quantity</label>
                                        <select name="tickets[{{ $ticket->id }}][quantity]" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                            <option value="0">0</option>
                                            @for($i = 1; $i <= min(10, $ticket->quantity); $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                        <input type="hidden" name="tickets[{{ $ticket->id }}][id]" value="{{ $ticket->id }}">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Proceed to Checkout
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection