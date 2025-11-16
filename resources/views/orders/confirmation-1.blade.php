@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <a href="{{ route('events.show', $order->event) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Event
        </a>
    </div>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-green-100">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-500 mr-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Order Confirmed!</h1>
                    <p class="text-lg text-gray-700">Thank you for your purchase</p>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Order Details</h2>
                <p class="text-gray-600">Order #{{ $order->order_number }}</p>
                <p class="text-gray-600">Date: {{ $order->created_at->format('F j, Y, g:i a') }}</p>
            </div>
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Event Information</h2>
                <p class="font-medium text-lg text-gray-900">{{ $order->event->title }}</p>
                <p class="text-gray-700">{{ $order->event->start_date->format('l, F j, Y') }}</p>
                <p class="text-gray-700">{{ $order->event->start_date->format('g:i A') }} - {{ $order->event->end_date->format('g:i A') }}</p>
                <p class="text-gray-700">{{ $order->event->venue }}</p>
            </div>
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Your Tickets</h2>
                <div class="border rounded-lg overflow-hidden mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Ticket
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Price
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantity
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->ticket->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">${{ number_format($item->price, 2) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $item->quantity }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">${{ number_format($item->price * $item->quantity, 2) }}</div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-50">
                                <td colspan="3" class="px-6 py-4 text-right font-medium">Total:</td>
                                <td class="px-6 py-4 font-bold">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Ticket download section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-700 mb-4">Your tickets have been emailed to you. You can also download them here:</p>
                    
                    <!-- Download all tickets button -->
                    <a href="{{ route('tickets.download.all', $order) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                        </svg>
                        Download All Tickets
                    </a>
                    
                    <!-- Show individual tickets if more than one -->
                    @if($order->items->count() > 1)
                        <div class="mt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Individual Tickets:</p>
                            <div class="space-y-2">
                                @foreach($order->items as $ticket)
                                    <div class="flex items-center justify-between bg-white p-3 rounded border">
                                        <div>
                                            <p class="font-medium">{{ $ticket->ticket_type }}</p>
                                            <p class="text-xs text-gray-500">Ticket #{{ $ticket->ticket_number }}</p>
                                        </div>
                                        <a href="{{ route('tickets.download', $ticket) }}" class="inline-flex items-center px-3 py-1 border border-gray-300 text-xs font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                            </svg>
                                            Download
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                   
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex justify-between">
                    <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Browse More Events
                    </a>
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        View My Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection