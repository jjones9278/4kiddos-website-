<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\EventAttendee;
use App\Services\PaymentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    protected $paymentService;
    
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    
    }
    
    /**
     * Display a listing of the user's tickets.
     *
     * @return 
     */
    public function index()
    {
        $attendees = EventAttendee::where('user_id', auth()->id())
            ->with(['event', 'ticket'])
            ->get();
            
        return view('tickets.index', compact('attendees'));
    }

    /**
     * Display tickets for a specific order.
     *
     * @param  \App\Models\Order  $order
     * @return 
     */
    public function show(Order $order)
    {
        // Check if order belongs to authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $attendees = EventAttendee::where('user_id', auth()->id())
            ->where('event_id', $order->event_id)
            ->with(['event', 'ticket'])
            ->get();
            
        return view('tickets.show', compact('attendees', 'order'));
    }

    /**
     * Download a ticket PDF.
     *
     * @param  \App\Models\EventAttendee  $attendee
     * @return 
     */
    public function download(EventAttendee $attendee)
    {
        // Check if attendee belongs to authenticated user
        if ($attendee->user_id !== auth()->id()) {
            abort(403);
        }

        // Verify file exists
        if (!$attendee->ticket_pdf_path || !Storage::disk('public')->exists($attendee->ticket_pdf_path)) {
            return back()->with('error', 'Ticket PDF not found.');
        }

        // Return file download
        return response()->download(
            Storage::disk('public')->path($attendee->ticket_pdf_path),
            'ticket_' . $attendee->check_in_code . '.pdf'
        );
    }
    
    public function purchaseForm(Event $event)
    {
        // Check if event is still available
        if ($event->available_until && now() > $event->available_until) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Tickets for this event are no longer available.');
        }

        return view('tickets.purchase', compact('event'));
    }

    public function processPurchase(Request $request, Event $event)
    {
        $request->validate([
            'tickets' => 'required|array|min:1',
            'tickets.*.id' => 'required|exists:tickets,id',
            'tickets.*.quantity' => 'required|integer|min:1',
        ]);

        $ticketData = [];

        // Check if tickets are still available
        foreach ($request->tickets as $ticketData) {
            $ticket = Ticket::findOrFail($ticketData['id']);
            
            if ($ticket->event_id !== $event->id) {
                return redirect()->route('tickets.purchase', $event)
                    ->with('error', 'Invalid ticket selected.');
            }

            if ($ticket->quantity < $ticketData['quantity']) {
                return redirect()->route('tickets.purchase', $event)
                    ->with('error', "Only {$ticket->quantity} tickets of type '{$ticket->name}' are available.");
            }

            $ticketData[] = [
                'ticket_id' => $ticket->id,
                'quantity' => $ticketData['quantity'],
                'price' => $ticket->price,
            ];
        }

        $orderData = [
            'event_id' => $event->id,
            'user_id' => auth()->id(),
            'tickets' => $ticketData,
        ];
        
        // Create pending order
        $order = $this->paymentService->processOrder($orderData);

        // Redirect to payment page 
        return redirect()->route('payment.checkout', $order);

        // Create order
        // DB::beginTransaction();
        // try {
        //     $total = 0;
        //     foreach ($request->tickets as $ticketData) {
        //         $ticket = Ticket::findOrFail($ticketData['id']);
        //         $total += $ticket->price * $ticketData['quantity'];
        //     }

        //     $order = Order::create([
        //         'user_id' => auth()->id(),
        //         'event_id' => $event->id,
        //         'order_number' => 'ORD-' . strtoupper(Str::random(10)),
        //         'total' => $total,
        //         'status' => 'pending', // Will be updated after payment
        //     ]);

        //     // Create order items and update ticket quantities
        //     foreach ($request->tickets as $ticketData) {
        //         $ticket = Ticket::findOrFail($ticketData['id']);
                
        //         OrderItem::create([
        //             'order_id' => $order->id,
        //             'ticket_id' => $ticket->id,
        //             'quantity' => $ticketData['quantity'],
        //             'price' => $ticket->price,
        //         ]);

        //         // Update ticket quantity
        //         $ticket->quantity -= $ticketData['quantity'];
        //         $ticket->save();
        //     }

        //     DB::commit();

        //     // Redirect to payment page (can be implemented later)
        //     return redirect()->route('payment.checkout', $order);
            
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //      Log::error('An error occurred during checkout. Please try again. ' . $e->getMessage());
        //     return redirect()->route('tickets.purchase', $event)
        //         ->with('error', 'An error occurred during checkout. Please try again.' . $e->getMessage());
        // }
    }
}
