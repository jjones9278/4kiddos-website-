<?php

use App\Models\User;
use App\Models\Category;
use App\Livewire\RegisterHost;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\SalesInquiryController;
use App\Http\Controllers\AttendeeCheckInController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NewsletterSubscriptionController;

// Public routes
Route::get('/', function () {
    return redirect('/events');
});

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('subscribe');

// Blog index with optional query filters (category, tag, search)
    Route::get('/blog', [BlogPostController::class, 'index'])->name('blog.index');

    // Show a single blog post
    Route::get('/blog/{post}', [BlogPostController::class, 'show'])->name('blog.show');

    // Filter by category (optional, if category page is separate from index filters)
    Route::get('/blog/category/{category}', [BlogPostController::class, 'category'])->name('blog.category');

    // Store a comment on a post
    Route::post('/blog/{post}/comments', [BlogPostController::class, 'storeComment'])->name('blog.comment');


// Route::redirect('/laravel/login', '/login')->name('login');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:id}', [EventController::class, 'show'])->name('events.show');


Route::get('/register-now', function () {
    return view('auth.registerHost');
})->name('register.now');

// Sales Routes
Route::get('/contact-sales', [SalesInquiryController::class, 'index'])->name('sales.contact');
Route::post('/contact-sales', [SalesInquiryController::class, 'submit'])->name('sales.contact.submit');

// For the links in the blade file
Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/resources', function () {
    return view('parenting-tips');
})->name('resources');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy.policy');

Route::get('/category-listing', function () {
    // Get all categories for the filter dropdown
    $categories = Category::orderBy('name')->get();
    return view('category.categories', compact('categories'));

})->name('category');


// Protected routes (will be used for future features like ticket purchasing)
Route::middleware(['auth'])->group(function () {
     // Ticket purchase & process routes
    Route::get('/tickets/purchase/{event}', [TicketController::class, 'purchaseForm'])->name('tickets.purchase');
    Route::post('/tickets/process/{event}', [TicketController::class, 'processPurchase'])->name('tickets.process');

    // Payment routes
    Route::get('/payment/checkout/{order}', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/process/{order}', [PaymentController::class, 'processPayment'])->name('payment.process');

    // // Ticket download routes
    // Route::get('/tickets/{ticket}/download', [App\Http\Controllers\PaymentController::class, 'downloadTicket'])->name('tickets.download');
    // Route::get('/orders/{order}/tickets/download', [App\Http\Controllers\PaymentController::class, 'downloadAllTickets'])->name('tickets.download.all');

    // Tickets routes
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{order}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/download/{attendee}', [TicketController::class, 'download'])->name('tickets.download');

    // Ticket verification routes
    Route::get('/tickets/verify/{ticketNumber}', [App\Http\Controllers\TicketVerifierController::class, 'verify'])->name('tickets.verify');
    Route::post('/tickets/verify/{ticketNumber}/mark-used', [App\Http\Controllers\TicketVerifierController::class, 'markAsUsed'])->name('tickets.mark-used');

    // QR Code check-in route
    Route::get('attendee/check-in/{code}', [App\Http\Controllers\AttendeeCheckInController::class, 'checkIn'])
        ->name('attendee.check-in')
        ->middleware('auth');

        // Generate QR code on-the-fly (no Imagick needed)
    Route::get('attendee/qrcode/{attendee}', [App\Http\Controllers\QrCodeController::class, 'generateQrCode'])
        ->name('attendee.qrcode')
        ->middleware('auth');

// ************************************************
//  New QR Code Scanner routes
// ************************************************
 // Scanner page
    Route::get('/scanner', [AttendeeCheckInController::class, 'showScannerPage'])
        ->name('attendee.scanner');
    
    // Process QR scan (AJAX endpoint)
    Route::post('/check-in/process', [AttendeeCheckInController::class, 'processCheckIn'])
        ->name('attendee.process-check-in');
    
    // Direct check-in by code
    // Route::get('/check-in/{code}', [AttendeeCheckInController::class, 'checkInByCode'])
    //     ->name('attendee.check-in');
// *********************************************
        // End
// *********************************************
    

    Route::get('/orders/confirmation/{order}', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    // Order confirmation route (already exists in your app)
    // Route::get('/orders/{order}/confirmation', [App\Http\Controllers\OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:id}', [OrderController::class, 'show'])->name('orders.show');
    

    

    // profile routes
    Route::get('admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');


    
});