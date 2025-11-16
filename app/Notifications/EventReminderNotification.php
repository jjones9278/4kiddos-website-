<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $event;
    protected $order;

    public function __construct(Event $event, Order $order)
    {
        $this->event = $event;
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $timeUntilEvent = now()->diffForHumans($this->event->start_date, true);
        
        return (new MailMessage)
            ->subject('Reminder: ' . $this->event->title . ' is coming up in ' . $timeUntilEvent)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('This is a reminder that you are registered for:')
            ->line($this->event->title)
            ->line('Date: ' . $this->event->start_date->format('l, F j, Y'))
            ->line('Time: ' . $this->event->start_date->format('g:i A') . ' - ' . $this->event->end_date->format('g:i A'))
            ->line('Venue: ' . $this->event->venue)
            ->action('View Your Ticket', url('/tickets/' . $this->order->id))
            ->line('We look forward to seeing you there!');
    }

    // public function toDatabase($notifiable)
    // {
    //     $timeUntilEvent = now()->diffForHumans($this->event->start_date, true);
        
    //     return [
    //         'title' => 'Event Reminder',
    //         'message' => $this->event->title . ' is coming up in ' . $timeUntilEvent,
    //         'event_id' => $this->event->id,
    //         'order_id' => $this->order->id,
    //     ];
    // }
}
