@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Order #{{ $order->order_number }} Details</h1>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium text-gray-900">Event Information</h3>
            <p class="mt-1 text-sm text-gray-500">Event: {{ $order->event->title }}</p>
            <p class="text-sm text-gray-500">Description: {{ $order->event->description }}</p>
            <p class="text-sm text-gray-500">Price: ${{ $order->event->price }}</p>
            <p class="text-sm text-gray-500">Quantity: {{ $order->quantity }}</p>
        </div>

        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium text-gray-900">Order Details</h3>
            <p class="mt-1 text-sm text-gray-500">Order Number: <strong class="text-gray-900">{{ $order->order_number }}</strong></p>
            <p class="mt-1 text-sm text-gray-500">Total: <strong class="text-gray-900">${{ $order->total }}</strong></p>
            <p class="mt-1 text-sm text-gray-500">Status: <strong class="text-gray-900">{{ ucfirst($order->status) }}</strong></p>
            <p class="mt-1 text-sm text-gray-500">Order Date: <strong class="text-gray-900">{{ $order->created_at->format('M d, Y h:i A') }}</strong></p>
        </div>

        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium text-gray-900">Order Items</h3>
            <ul class="divide-y divide-gray-200">
                @foreach($order->items as $orderItem)
                    <li class="py-3 flex justify-between">
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-900">{{ $orderItem->ticket->name }}</span>
                        </div>
                        <div class="text-sm text-gray-500">
                            Quantity: {{ $orderItem->quantity }} - Price: ${{ $orderItem->price }} each
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Back to Orders
        </a>
    </div>
</div>
@endsection
