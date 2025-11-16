<?php

namespace App\Http\Controllers;

use App\Models\SalesInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\SalesInquiry as SalesInquiryModel;

class SalesInquiryController extends Controller
{
    /**
     * Display the contact sales form
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('contact-sales');
    }

    /**
     * Handle the contact sales form submission
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submit(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'interest' => 'required|string|in:event_management,ticketing,attendee_management,payment_processing,enterprise_solution,other',
            'event_size' => 'required|string|in:small,medium,large,enterprise',
            'message' => 'required|string',
            'consent' => 'required|accepted',
        ]);

        // Store the inquiry in the database
        $inquiry = SalesInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'],
            'phone' => $validated['phone'] ?? null,
            'interest' => $validated['interest'],
            'event_size' => $validated['event_size'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        // Send email notification to sales team
        // Mail::to(config('mail.sales_address', 'sales@eventmanagement.com'))
        //     ->send(new SalesInquiry($inquiry));

        // Redirect back with success message
        return back()->with('success', 'Thank you for your inquiry. Our sales team will contact you shortly.');
    }
}

