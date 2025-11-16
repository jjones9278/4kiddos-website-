<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $event;
    public $order;
    public $attendees;

    /**
     * Create a new message instance.
     *
     * @param Event $event
     * @param Order $order
     * @param array $attendees
     * @return void
     */
    public function __construct(Event $event, Order $order, array $attendees)
    {
        $this->event = $event;
        $this->order = $order;
        $this->attendees = $attendees;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->subject('Your Tickets for ' . $this->event->title)
            ->view('emails.tickets');

        // Attach PDF tickets
        foreach ($this->attendees as $attendee) {
            $mail->attach(storage_path('app/public/' . $attendee->ticket_pdf_path), [
                'as' => 'ticket_' . $attendee->check_in_code . '.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}