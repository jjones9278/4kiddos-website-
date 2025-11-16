<!-- resources/views/orders/confirmation.blade.php -->
@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Card -->
        <div class="bg-white shadow-xl rounded-lg overflow-hidden">
            <!-- Header with success message -->
            <div class="bg-gradient-to-r from-green-500 to-teal-600 py-8 px-6">
                <div class="flex items-center justify-center">
                    <div class="flex-shrink-0 bg-white rounded-full p-2">
                        <svg class="h-8 w-8 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="ml-4 text-white">
                        <h2 class="text-2xl font-bold">Payment Successful!</h2>
                        <p class="text-green-100">Your order has been confirmed and tickets have been issued.</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="px-6 py-8 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">Order Summary</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">Order Number</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $order->order_number }}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">Order Date</p>
                            <p class="text-gray-800">{{ $order->created_at->format('F j, Y, g:i a') }}</p>
                        </div>
                        {{-- <div>
                            <p class="text-sm font-medium text-gray-500">Payment Method</p>
                            <p class="text-gray-800">{{ ucfirst($order->payment_method) }}</p>
                        </div> --}}
                    </div>
                    
                    <div>
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">Event</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $order->event->title }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Event Date</p>
                            <p class="text-gray-800">{{ $order->event->start_date->format('F j, Y, g:i a') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ticket Items -->
            <div class="px-6 py-8 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">Tickets</h3>
                
                <div class="overflow-hidden border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket Type</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->ticket->name }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($item->ticket->description, 50) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                                    ${{ number_format($item->price, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-right">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-right">
                                    Total:
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-base font-semibold text-gray-900 text-right">
                                    ${{ number_format($order->total_amount, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Download Tickets -->
            <div class="px-6 py-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">Your Tickets</h3>
                
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-700">
                                Your tickets have been emailed to <span class="font-medium">{{ auth()->user()->email }}</span>. You can also download them below or view them in your account.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach($order->attendees as $attendee)
                        <div class="relative rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            <div class="flex justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">{{ $attendee->ticket->name }}</h4>
                                    <p class="mt-1 text-sm text-gray-500">Check-in Code: <span class="font-mono">{{ $attendee->check_in_code }}</span></p>
                                </div>
                                <div class="flex space-x-2">
                                    {{-- {{ Storage::url($attendee->ticket_pdf_path) }} --}}
                                    <a href="{{ Storage::url($attendee->ticket_pdf_path) }}" target="_blank" class="inline-flex items-center rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                        <svg class="h-4 w-4 mr-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Call to Action Buttons -->
            <div class="bg-gray-50 px-6 py-6 flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('events.show', $order->event) }}" class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-teal-600 hover:bg-teal-700 shadow-sm">
                    <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    View Event Details
                </a>
                {{-- {{ route('tickets.index') }} --}}
                <a href="{{ route('tickets.index') }}" class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-teal-700 bg-white hover:bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300">
                    <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                    Manage My Tickets
                </a>
            </div>
        </div>

        <!-- Additional Information Section -->
        <div class="mt-8 bg-white shadow-xl rounded-lg overflow-hidden">
            <div class="px-6 py-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">Important Information</h3>
                
                <div class="space-y-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-base font-medium text-gray-900">Event Access</h4>
                            <p class="mt-1 text-sm text-gray-500">Please arrive at least 30 minutes before the event starts. You'll need to present your ticket (digital or printed) and a valid ID.</p>
                        </div>
                    </div>
                    
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-base font-medium text-gray-900">Need Help?</h4>
                            <p class="mt-1 text-sm text-gray-500">If you have any questions or issues with your tickets, please contact us at <a href="mailto:support@eventsite.com" class="text-teal-600 hover:text-teal-500">support@eventsite.com</a> or call our customer service at (555) 123-4567.</p>
                        </div>
                    </div>
                    
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-base font-medium text-gray-900">Refund Policy</h4>
                            <p class="mt-1 text-sm text-gray-500">Tickets can be refunded up to 7 days before the event. After that period, no refunds will be issued. You can request a refund from your account dashboard.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Share Event Section -->
        <div class="mt-8 bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Share This Event</h3>
                <p class="text-sm text-gray-500 mb-6">Let your friends know about this amazing event!</p>
                
                <div class="flex space-x-4">
                    <a href="https://twitter.com/intent/tweet?text=I'm attending {{ urlencode($order->event->title) }}! Check it out at {{ urlencode(route('events.show', $order->event)) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-400 hover:bg-blue-500">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M23.954 4.569c-.885.389-1.83.654-2.825.775 1.014-.611 1.794-1.574 2.163-2.723-.951.555-2.005.959-3.127 1.184-.896-.959-2.173-1.559-3.591-1.559-2.717 0-4.92 2.203-4.92 4.917 0 .39.045.765.127 1.124C7.691 8.094 4.066 6.13 1.64 3.161c-.427.722-.666 1.561-.666 2.475 0 1.71.87 3.213 2.188 4.096-.807-.026-1.566-.248-2.228-.616v.061c0 2.385 1.693 4.374 3.946 4.827-.413.111-.849.171-1.296.171-.314 0-.615-.03-.916-.086.631 1.953 2.445 3.377 4.604 3.417-1.68 1.319-3.809 2.105-6.102 2.105-.39 0-.779-.023-1.17-.067 2.189 1.394 4.768 2.209 7.557 2.209 9.054 0 13.999-7.496 13.999-13.986 0-.209 0-.42-.015-.63.961-.689 1.8-1.56 2.46-2.548l-.047-.02z"/>
                        </svg>
                        Twitter
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('events.show', $order->event)) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.676 0H1.324C.593 0 0 .593 0 1.324v21.352C0 23.408.593 24 1.324 24h11.494v-9.294H9.689v-3.621h3.129V8.41c0-3.099 1.894-4.785 4.659-4.785 1.325 0 2.464.097 2.796.141v3.24h-1.921c-1.5 0-1.792.721-1.792 1.771v2.311h3.584l-.465 3.63H16.56V24h6.115c.733 0 1.325-.592 1.325-1.324V1.324C24 .593 23.408 0 22.676 0"/>
                        </svg>
                        Facebook
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('events.show', $order->event)) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-700 hover:bg-blue-800">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                        LinkedIn
                    </a>
                    <button onclick="navigator.clipboard.writeText('{{ route('events.show', $order->event) }}'); alert('Link copied to clipboard!');" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="h-5 w-5 mr-2 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        Copy Link
                    </button>
                </div>
            </div>
        </div>

        <!-- Final Call to Action -->
        <div class="mt-8 text-center">
            <a href="{{ route('events.index') }}" class="inline-flex items-center text-teal-600 hover:text-teal-500">
                <svg class="h-5 w-5 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                </svg>
                Browse More Events
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Add confetti effect for successful purchase
    document.addEventListener('DOMContentLoaded', function() {
        // You can add confetti.js or a similar library here
        // Example: if you have confetti.js loaded
        if (typeof confetti !== 'undefined') {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        }
    });
</script>
@endpush