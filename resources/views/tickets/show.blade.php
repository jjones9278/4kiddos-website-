@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2>Your Tickets</h2>
                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Back to All Tickets</a>
                </div>
                <div class="card-body">
                    @if(session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="order-summary mb-4">
                        <h4>Order #{{ $order->order_number }}</h4>
                        <p>Date: {{ $order->created_at->format('M d, Y - H:i') }}</p>
                        <p>Total: ${{ number_format($order->total, 2) }}</p>
                    </div>

                    <h4>Tickets</h4>
                    @if($attendees->isEmpty())
                        <div class="alert alert-info">
                            No tickets found for this order.
                        </div>
                    @else
                        <div class="row">
                            @foreach($attendees as $attendee)
                                <div class="col-md-6 mb-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0">{{ $attendee->event->title }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <p><strong>Ticket Type:</strong> {{ $attendee->ticket->name }}</p>
                                            <p><strong>Event Date:</strong> {{ $attendee->event->start_date->format('M d, Y - H:i') }}</p>
                                            <p><strong>Location:</strong> {{ $attendee->event->venue }}</p>
                                            <p><strong>Check-in Code:</strong> <code>{{ $attendee->check_in_code }}</code></p>
                                            
                                            <div class="text-center mt-3">
                                                <a href="{{ route('tickets.download', $attendee) }}" class="btn btn-primary">
                                                    <i class="fas fa-download"></i> Download PDF Ticket
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection