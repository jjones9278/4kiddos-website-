<?php

namespace App\Http\Controllers;

use App\Models\EventAttendee;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendeeCheckInController extends Controller
{
    /**
     * Handle the check-in process via QR code scan.
     */
    public function checkIn(Request $request, $code)
    {
        // Find the attendee by check-in code
        $attendee = EventAttendee::where('check_in_code', $code)->first();
        
        if (!$attendee) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR code or attendee not found.',
            ], 404);
        }
        
        // Check if already checked in
        if ($attendee->status === 'checked_in') {
            return response()->json([
                'success' => false,
                'message' => 'Attendee already checked in at ' . $attendee->check_in_time->format('M d, Y h:i A'),
            ], 422);
        }
        
        // Check if registration is cancelled
        if ($attendee->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'This registration has been cancelled.',
            ], 422);
        }

        // Validate event dates
        $event = $attendee->event;
        $today = \Carbon\Carbon::today();
        
        // Check if today is within the event dates
        if (!$today->between($event->start_date, $event->end_date)) {
            return redirect()->back()->with('error', 'Today is not a valid event date.');
        }
        
        // Process check-in
        $attendee->update([
            'status' => 'checked_in',
            'check_in_time' => now(),
        ]);
        
        // Send notification to attendee
        Notification::make()
            ->title('Checked In Successfully')
            ->body("You have been checked in to {$attendee->event->title}.")
            ->success()
            ->sendToDatabase($attendee->user);
            
        return response()->json([
            'success' => true,
            'message' => 'Check-in successful!',
            'attendee' => [
                'id' => $attendee->id,
                'name' => $attendee->user->name,
                'event' => $attendee->event->title,
                'ticket' => $attendee->ticket->name,
                'check_in_time' => $attendee->check_in_time->format('M d, Y h:i A'),
            ],
        ]);
    }

    // New Methods for QR Code Scanning
    public function showScannerPage()
    {
        // Check if user has access to scan tickets
        // Only allow authorized staff to access the scanner
        // if (!Auth::user()->can('manage_events')) {
        //     abort(403, 'Unauthorized access');
        // }

        // if(!auth()->user()->isHost() || !auth()->user()->isAdmin()) {
        //     abort(403, 'Unauthorized access');
        // }
        
        return view('attendee.scanner');
    }

    public function processCheckIn(Request $request)
    {
        $code = $request->input('code');
        
        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR code'
            ]);
        }
        
        $attendee = EventAttendee::where('check_in_code', $code)->first();
        
        if (!$attendee) {
            return response()->json([
                'success' => false,
                'message' => 'Attendee not found'
            ]);
        }
        
        // If already checked in, return specific response
        if ($attendee->status === 'checked_in') {
            return response()->json([
                'success' => false,
                'message' => 'Attendee already checked in at ' . $attendee->check_in_time->format('M d, Y h:i A'),
                'attendee' => [
                    'name' => $attendee->user->name,
                    'event' => $attendee->event->title,
                    'ticket' => $attendee->ticket->name,
                    'status' => $attendee->status
                ]
            ]);
        }
        
        if ($attendee->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Registration has been cancelled',
                'attendee' => [
                    'name' => $attendee->user->name,
                    'event' => $attendee->event->title,
                    'ticket' => $attendee->ticket->name,
                    'status' => $attendee->status
                ]
            ]);
        }
        
        try {
            // Validate event dates
            $event = $attendee->event;
            $today = \Carbon\Carbon::today();
            
            // Check if today is within the event dates
            if (!$today->between($event->start_date, $event->end_date)) {
                return redirect()->back()->with('error', 'Today is not a valid event date.');
            }
            
            // Update attendee status
            $attendee->update([
                'status' => 'checked_in',
                'check_in_time' => now()
            ]);
            
            // Send notification to attendee
            Notification::make()
                ->title('Checked In Successfully')
                ->body("You have been checked in to {$attendee->event->title}.")
                ->success()
                ->sendToDatabase($attendee->user);
            
            // Refresh the model to get updated data
            $attendee->refresh();
            
            return response()->json([
                'success' => true,
                'message' => 'Check-in successful',
                'attendee' => [
                    'name' => $attendee->user->name,
                    'event' => $attendee->event->title,
                    'ticket' => $attendee->ticket->name,
                    'status' => $attendee->status,
                    'check_in_time' => $attendee->check_in_time->format('M d, Y h:i A')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during check-in: ' . $e->getMessage()
            ]);
        }
    }
    
    public function checkInByCode($code)
    {
        $attendee = EventAttendee::where('check_in_code', $code)->first();
        
        if (!$attendee) {
            return redirect()->back()->with('error', 'Invalid check-in code');
        }
        
        if (in_array($attendee->status, ['registered', 'confirmed'])) {
            // Validate event dates
            $event = $attendee->event;
            $today = \Carbon\Carbon::today();
            
            // Check if today is within the event dates
            if (!$today->between($event->start_date, $event->end_date)) {
                return redirect()->back()->with('error', 'Today is not a valid event date.');
            }
            $attendee->update([
                'status' => 'checked_in',
                'check_in_time' => now()
            ]);
            
            return redirect()->back()->with('success', "{$attendee->user->name} has been checked in successfully");
        }
        
        return redirect()->back()->with('error', "Unable to check in attendee (Status: {$attendee->status})");
    }
}