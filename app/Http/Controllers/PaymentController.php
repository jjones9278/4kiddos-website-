<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\Payment;
use App\Mail\TicketsMail;
use Stripe\PaymentIntent;
use Illuminate\Support\Str;
use Termwind\Components\Dd;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\EventAttendee;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\PaymentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use BaconQrCode\Renderer\ImageRenderer;
// use SimpleSoftwareIO\QrCode\Facades\QrCode;
// use SimpleSoftwareIO\QrCode\QrCode;
use Illuminate\Support\Facades\Storage;
use Stripe\Exception\ApiErrorException;
use Filament\Notifications\Notification;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use App\Notifications\EventReminderNotification;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;

class PaymentController extends Controller
{
    protected $paymentService;
    
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    
    }
    public function checkout(Order $order)
    {
        // Make sure the order belongs to the authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // For now, we'll just show a summary page
        return view('payments.checkout', compact('order'));
    }

    public function processPayment(Request $request, Order $order)
    {
        // Validate request
        $request->validate([
            // 'payment_method' => 'required|in:credit_card,paypal',
            'payment_method_id' => 'required_if:payment_method,credit_card',
        ]);

        // Make sure the order belongs to the authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this order');
        }

        // Check if order has already been paid
        if ($order->status === 'completed') {
            return redirect()->route('orders.confirmation', $order)
                ->with('message', 'This order has already been paid for.');
        }

        DB::beginTransaction();

        try {

            Stripe::setApiKey(config('services.stripe.secret'));

            // 1. Get or create Stripe customer
            $user = auth()->user();

            if (!$user->stripe_customer_id) {
                $customer = \Stripe\Customer::create([
                    'email' => $user->email,
                ]);
                $user->stripe_customer_id = $customer->id;
                $user->save();
            } else {
                $customer = \Stripe\Customer::retrieve($user->stripe_customer_id);
            }

            // 2. Attach payment method
            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method_id);

            if ($paymentMethod->customer !== $customer->id) {
                $paymentMethod->attach(['customer' => $customer->id]);
            }


            $paymentIntent = PaymentIntent::create([
                'amount' => round($order->total_amount * 100),
                'currency' => 'usd',
                'payment_method' => $request->payment_method_id,
                'confirm' => true,
                'customer' => $customer->id,
                'automatic_payment_methods' => [
                    'enabled' => true,
                    'allow_redirects' => 'never', 
                ],
                'metadata' => [
                    'order_id' => $order->id,
                ]
            ]);


            if ($paymentIntent->status === 'succeeded') {
                
                $this->paymentService->confirmPayment($order, $paymentIntent->id, "credit_card");
                
                // Create payment record //DELETE THIS
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_amount' => $order->total_amount,
                    'payment_status' => 'successful',
                    'transaction_id' => $paymentIntent->id,
                    'payment_method' => 'credit_card'
                ]);

                
                $createdAttendees = [];
                
                // Create attendees with unique check-in codes
                foreach ($order->items as $item) {
                    for ($i = 0; $i < $item->quantity; $i++) {
                        // Generate unique check-in code
                        $checkInCode = $this->generateUniqueCheckInCode();
                        
                        // Create attendee record
                        $attendee = EventAttendee::create([
                            'event_id' => $order->event_id,
                            'user_id' => Auth::id(),
                            'ticket_id' => $item->ticket_id,
                            'order_item_id' => $item->id,
                            'status' => 'registered',
                            'check_in_code' => $checkInCode
                        ]);
                        
                        // Generate QR code for this attendee
                        $this->generateTicketQrCode($attendee);
                        
                        $createdAttendees[] = $attendee;
                    }
                }

                
                // Schedule event reminders
                $event = Event::find($order->event_id);
                $user = Auth::user();
                
                // Schedule 7-day reminder
                $sevenDaysBefore = $event->start_date->copy()->subDays(7);
                if ($sevenDaysBefore->greaterThan(now())) {
                    // $user->notify((new EventReminderNotification($event, $order))
                    // ->delay($sevenDaysBefore));
                }

                
                
                // Schedule 24-hour reminder
                $oneDayBefore = $event->start_date->copy()->subHours(24);
                if ($oneDayBefore->greaterThan(now())) {
                    // $user->notify((new EventReminderNotification($event, $order))
                    // ->delay($oneDayBefore));
                }
                

                
                // Send ticket notification via Filament
                // $this->sendTicketNotification($user, $event, $createdAttendees, $order);
                
                // Redirect to confirmation page
                $order->load('attendees.ticket'); // Load attendees + their ticket info

                // dd($order);
                DB::commit();
                return redirect()->route('orders.confirmation', $order);
                
            } else {
                $order->payment_status ='failed';
                foreach ($order->items as $item) {
                    $item->ticket->decrement('sold', $item->quantity);
                    $ticket = Ticket::find($item->ticket_id);
                    $ticket->delete();
                }
                // Update host wallet
                $wallet = $order->event->organizer->wallet;
                $wallet->decrement('balance', $order->host_earning);

                // Delete order
                $order->delete();

                DB::commit();
            
                // Return with specific error message
                return back()->with('stripe_error', 'Payment not completed')->withInput();
            }
           
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stripe Payment Error: ' . $e->getMessage());
            return back()->with('stripe_error', $e->getMessage())->withInput();
        }
    }

    /**
     * Generate a unique check-in code for an attendee
     *
     * @return string
     */
    private function generateUniqueCheckInCode()
    {
        $code = strtoupper(Str::random(8));
        
        // Ensure the code is unique
        while (EventAttendee::where('check_in_code', $code)->exists()) {
            $code = strtoupper(Str::random(8));
        }
        
        return $code;
    }

    /**
     * Generate QR code for an attendee's ticket
     *
     * @param EventAttendee $attendee
     * @return void
     */
    private function generateTicketQrCode(EventAttendee $attendee)
    {
        // Get related models
        $event = Event::findOrFail($attendee->event_id);
        $ticket = Ticket::findOrFail($attendee->ticket_id);
        $user = User::findOrFail($attendee->user_id);
        
        // Create QR code with BaconQrCode
        $renderer = new ImageRenderer(
                        new RendererStyle(200),
                        new SvgImageBackEnd()
                    );
        // $renderer = new \BaconQrCode\Renderer\Image\SvgRenderer();
        $writer = new \BaconQrCode\Writer($renderer);
        
        // Generate QR code content (includes check-in code and attendee ID)
        $qrContent = json_encode([
            'attendee_id' => $attendee->id,
            'check_in_code' => $attendee->check_in_code,
            'event_id' => $event->id,
            'ticket_id' => $ticket->id
        ]);
        
        // Generate SVG QR code
        $qrCodeSvg = $writer->writeString($qrContent);
        
        // Create directory if it doesn't exist
        $ticketDirectory = storage_path('app/public/tickets/' . $event->id);
        if (!File::exists($ticketDirectory)) {
            File::makeDirectory($ticketDirectory, 0755, true);
        }
        
        // Save SVG file
        $svgPath = $ticketDirectory . '/' . $attendee->id . '_qrcode.svg';
        File::put($svgPath, $qrCodeSvg);
        
        // Assign path to attendee record
        $attendee->qr_code_path = 'tickets/' . $event->id . '/' . $attendee->id . '_qrcode.svg';
        $attendee->save();
        
        // Generate PDF ticket
        $this->generatePdfTicket($attendee, $event, $ticket, $user);
    }
    // private function generateTicketQrCode(EventAttendee $attendee)
    // {
    //     // Get related models
    //     $event = Event::findOrFail($attendee->event_id);
    //     $ticket = Ticket::findOrFail($attendee->ticket_id);
    //     $user = User::findOrFail($attendee->user_id);
        
    //     // Create directory if it doesn't exist
    //     $ticketDirectory = storage_path('app/public/tickets/' . $event->id);
    //     if (!File::exists($ticketDirectory)) {
    //         File::makeDirectory($ticketDirectory, 0755, true);
    //     }
        
    //     // Generate QR code content (includes check-in code and attendee ID)
    //     $qrContent = json_encode([
    //         'attendee_id' => $attendee->id,
    //         'check_in_code' => $attendee->check_in_code,
    //         'event_id' => $event->id,
    //         'ticket_id' => $ticket->id
    //     ]);
        
    //     // Use Laravel QR code package (simpler approach)
    //     $qrCodePath = 'tickets/' . $event->id . '/' . $attendee->id . '_qrcode.svg';
    //     $fullPath = storage_path('app/public/' . $qrCodePath);
        
    //     QrCode::format('svg')
    //         ->size(200)
    //         ->generate($qrContent, $fullPath);
        
    //     // Assign path to attendee record
    //     $attendee->qr_code_path = $qrCodePath;
    //     $attendee->save();
        
    //     // Generate PDF ticket
    //     $this->generatePdfTicket($attendee, $event, $ticket, $user);
    // }

    /**
     * Generate PDF ticket for an attendee
     *
     * @param EventAttendee $attendee
     * @param Event $event
     * @param Ticket $ticket
     * @param User $user
     * @return void
     */
  private function generatePdfTicket(EventAttendee $attendee, Event $event, Ticket $ticket, User $user)
    {
        try {
            // Create directory if it doesn't exist
            $ticketDirectory = storage_path('app/public/tickets/' . $event->id);
            if (!File::exists($ticketDirectory)) {
                File::makeDirectory($ticketDirectory, 0755, true);
            }

            // Get QR code path (use relative path for view)
            $qrCodeUrl = Storage::url($attendee->qr_code_path);

            // Set up PDF
            $pdf = PDF::loadView('tickets.pdf', [
                'attendee' => $attendee,
                'event' => $event,
                'ticket' => $ticket,
                'user' => $user,
                'qrCodeUrl' => $qrCodeUrl
            ]);

            // Save PDF
            $pdfFileName = $attendee->id . '_ticket.pdf';
            $pdfRelativePath = 'tickets/' . $event->id . '/' . $pdfFileName;
            $pdfFullPath = storage_path('app/public/' . $pdfRelativePath);
            
            $pdf->save($pdfFullPath);

            // Update attendee record with PDF path
            $attendee->ticket_pdf_path = $pdfRelativePath;
            $attendee->save();
            
            // Log successful generation
            Log::info("PDF ticket generated successfully for attendee ID: " . $attendee->id);
            
            // return true;
        } catch (\Exception $e) {
            Log::error("PDF generation failed: " . $e->getMessage());
            // return false;
        }
    }

    /**
     * Send ticket notification via Filament
     *
     * @param User $user
     * @param Event $event
     * @param array $attendees
     * @param Order $order
     * @return void
     */
    // private function sendTicketNotification(User $user, Event $event, array $attendees, Order $order)
    // {
    //     // Generate ticket download links
    //     $ticketLinks = [];
    //     foreach ($attendees as $attendee) {
    //         $ticketLinks[] = [
    //             'ticket_name' => Ticket::find($attendee->ticket_id)->name,
    //             'pdf_url' => Storage::url($attendee->ticket_pdf_path),
    //             'qr_code_url' => Storage::url($attendee->qr_code_path),
    //             'check_in_code' => $attendee->check_in_code
    //         ];
    //     }
        
    //     // Create Filament notification
    //     Notification::make()
    //         ->title('Event Tickets: ' . $event->title)
    //         ->body('Your tickets for ' . $event->title . ' are ready!')
    //         ->actions([
    //             \Filament\Notifications\Actions\Action::make('view_tickets')
    //                 ->label('View Tickets')
    //                 ->url(route('tickets.show', $order->id))
    //                 ->button(),
    //         ])
    //         ->color('success')
    //         ->icon('heroicon-o-ticket')
    //         ->data([
    //             'event_id' => $event->id,
    //             'order_id' => $order->id,
    //             'tickets' => $ticketLinks
    //         ])
    //         ->sendToDatabase($user);
        
    //     // Also send email with PDF tickets attached
    //     Mail::to($user->email)->send(new TicketsMail($event, $order, $attendees));
    // }
   
    private function sendTicketNotification(User $user, Event $event, array $attendees, Order $order)
    {
        // Generate ticket download links
        $ticketLinks = [];
        foreach ($attendees as $attendee) {
            $ticketLinks[] = [
                'ticket_name' => Ticket::find($attendee->ticket_id)->name,
                'pdf_url' => route('tickets.download', $attendee->id),
                'check_in_code' => $attendee->check_in_code
            ];
        }
        
        // Create Filament notification
        Notification::make()
            ->title('Event Tickets: ' . $event->title)
            ->body('Your tickets for ' . $event->title . ' are ready!')
            ->actions([
                \Filament\Notifications\Actions\Action::make('view_tickets')
                    ->label('View Tickets')
                    ->url(route('tickets.show', $order->id))
                    ->button(),
                \Filament\Notifications\Actions\Action::make('manage_tickets')
                    ->label('Manage My Tickets')
                    ->url(route('tickets.index'))
                    ->button(),
            ])
            ->color('success')
            ->icon('heroicon-o-ticket')
            // ->data([
            //     'event_id' => $event->id,
            //     'order_id' => $order->id,
            //     'tickets' => $ticketLinks
            // ])
            ->sendToDatabase($user);
        
        // Also send email with PDF tickets attached
        Mail::to($user->email)->send(new TicketsMail($event, $order, $attendees));
    }

}
