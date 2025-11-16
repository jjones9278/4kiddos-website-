<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketVerifierController extends Controller
{
    public function verify($ticketNumber)
    {
        // Find the ticket
        $ticket = Ticket::where('ticket_number', $ticketNumber)->first();
        
        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid ticket'
            ], 404);
        }
        
        // Check if ticket has been used
        if ($ticket->status === 'used') {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket has already been used',
                'ticket' => $ticket
            ], 400);
        }
        
        // For API requests, return the ticket info
        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Valid ticket',
                'ticket' => $ticket->load('order', 'order.event', 'order.user')
            ]);
        }
        
        // For web requests, show the verification page
        return view('tickets.verify', compact('ticket'));
    }
    
    public function markAsUsed(Request $request, $ticketNumber)
    {
        // Require authentication for this action
        if (!auth()->user() || !auth()->user()->hasRole('admin|event-organizer')) {
            abort(403);
        }
        
        $ticket = Ticket::where('ticket_number', $ticketNumber)->first();
        
        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid ticket'
            ], 404);
        }
        
        // Mark as used
        $ticket->status = 'used';
        $ticket->used_at = now();
        $ticket->checked_in_by = auth()->id();
        $ticket->save();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Ticket marked as used',
            'ticket' => $ticket
        ]);
    }
}