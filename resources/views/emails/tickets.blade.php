<!DOCTYPE html>
<html>
<head>
    <title>Your Tickets</title>
</head>
<body>
    <h1>Your Tickets for {{ $event->title }}</h1>
    <p>Thank you for your purchase!</p>

    <div>
        <p><strong>Event:</strong> {{ $event->title }}</p>
        <p><strong>Date:</strong> {{ date('F j, Y', strtotime($event->start_date)) }}</p>
        <p><strong>Time:</strong> {{ date('g:i A', strtotime($event->start_date)) }}</p>
    </div>

    <p>
        <a href="{{ route('tickets.show', $order->id) }}" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px;">
            View Tickets
        </a>
    </p>
</body>
</html>