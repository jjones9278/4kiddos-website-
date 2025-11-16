@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <a href="{{ route('tickets.purchase', $order->event) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Tickets
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-indigo-500">
            <h1 class="text-2xl font-bold text-gray-100">Complete Your Purchase</h1>
            <p class="text-lg text-gray-100">{{ $order->event->title }}</p>
            <p class="text-sm text-gray-100">Order #{{ $order->order_number }}</p>
        </div>

        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Order Summary</h2>
            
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
                            <td class="px-6 py-4 font-bold">${{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <h2 class="text-xl font-bold text-gray-900 mb-4">Payment Information</h2>

            

            @if (session('stripe_error'))
		        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
		            <p class="font-bold">Payment Error</p>
		            <p>{{ session('stripe_error') }}</p>
		        </div>
		    @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <p class="font-bold">Payment Error</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif
            
           

            <form id="payment-form" action="{{ route('payment.process', $order) }}" method="POST">
                @csrf

                <div id="card-element" class="p-4 border rounded-md"></div>
                <div id="card-errors" class="text-red-500 mt-2"></div>

                <input type="hidden" name="payment_method_id" id="payment_method_id">

                <button type="submit"
                    class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Pay Now
                </button>
            </form>

            <script>
                const stripe = Stripe("{{ config('services.stripe.key') }}");
                const elements = stripe.elements();
                const card = elements.create('card', {
                    hidePostalCode: true
                });
                card.mount('#card-element');

                const form = document.getElementById('payment-form');
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const {error, paymentMethod} = await stripe.createPaymentMethod({
                        type: 'card',
                        card: card,
                    });

                    if (error) {
                        document.getElementById('card-errors').textContent = error.message;
                    } else {
                        document.getElementById('payment_method_id').value = paymentMethod.id;
                        form.submit();
                    }
                });
            </script>

        </div>
    </div>
</div>
@endsection