@extends('layouts.app')

@section('title', 'FAQ - 4kiddos Help Center')

@section('content')
<div class="min-h-screen bg-gray-100">
    <!-- Hero Section with Background Image -->
    <div class="relative bg-gray-900 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img src="/api/placeholder/1920/600" alt="Kids playing at event" 
                 class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-900/80 to-indigo-900/80"></div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="text-5xl font-bold text-white mb-4 drop-shadow-lg">Help Center</h1>
                <p class="text-xl text-gray-100 max-w-3xl mx-auto drop-shadow-sm">
                    Need a hand? We've got you. Whether you're trying to book your first event, list your own, or just wonder how it all works, we're here to simplify things.
                </p>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-900">Frequently Asked Questions</h2>
            </div>

            <!-- Two Column FAQ Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200">
                <!-- Left Column -->
                <div class="divide-y divide-gray-200">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">What is 4kiddos?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            4kiddos is a fun-first event and activity marketplace for kids and their grown-ups. Think of it like Eventbrite, but built with bubbles, crayons, and curiosity in mind. Parents can find and book events, and organizers can list their excellent, kid-friendly experiences.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Is it free to use 4kiddos?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Yes! Browsing and creating an account are free. Some events are free, some are paid—that depends on the organizer. But the platform? That's on us.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">How do I find events near me?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Super easy! Head to the homepage and use the search bar or filters to explore events by city, age, or category. You can also save your preferences for faster future finds.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Can I list an event I'm hosting?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Yes! If you're an organizer or a parent planning a small group meetup, you can list your event on 4kiddos. Head to the "List an Event" page to get started.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">What ages is 4kiddos for?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            We currently feature events for kids ages 0–12, with filters for infants, toddlers, preschoolers, elementary schoolers, and tweens.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">How do I cancel or change a booking?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            The organizer manages each event, so cancellation and refund policies may vary. Check the event page for details or contact the organizer directly. If you're stuck, we're happy to help at 
                            <a href="mailto:hello@only4kiddos.com" class="text-indigo-600 hover:text-indigo-800 underline">hello@only4kiddos.com</a>.
                        </p>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="divide-y divide-gray-200">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">I signed up—now what?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Welcome to the fam! You can start bookmarking events, following your favorite organizers, and getting personalized picks based on your profile. We'll also send you local highlights in our email updates.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">I want to recommend a venue or event. Can I do that?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Absolutely! We love community suggestions. Send your tips, favorite spots, or event ideas to 
                            <a href="mailto:hello@only4kiddos.com" class="text-indigo-600 hover:text-indigo-800 underline">hello@only4kiddos.com</a>.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Do I need to create an account to book an event?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Yes. You'll need to create a free 4kiddos account to book events, save your favorites, and see your upcoming bookings in one place.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">What payment methods are accepted?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Event organizers choose how to accept payments. Most accept credit/debit cards directly through 4kiddos. Some may offer external links; always check the event page for details.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">How do I know an event is safe and legit?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            We review each event before it's published. If we ever see anything suspicious, it gets flagged. Still, we always recommend reading the event description and reviews before booking.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Can I message the event organizer directly?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Yes! Once logged in, you can use the "Contact Organizer" button on any event listing to ask questions or clarify details.
                        </p>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">I missed an event. Can I get a refund?</h3>
                        <p class="text-gray-700 leading-relaxed">
                            The individual organizer handles refunds. We suggest contacting them directly through your booking confirmation email or the event page.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Still Stuck Section -->
        <div class="mt-12 bg-white rounded-xl p-8 text-center border border-gray-200 shadow-sm">
            <div class="max-w-md mx-auto">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-purple-600 rounded-full mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Still stuck?</h3>
                <p class="text-gray-700 mb-6">
                    No worries—our team is small but mighty, and we love helping.
                </p>
                <a href="mailto:hello@only4kiddos.com" 
                   class="inline-flex items-center px-6 py-3 bg-purple-600 text-white font-medium rounded-lg hover:bg-purple-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Email us anytime
                </a>
                <p class="text-sm text-gray-600 mt-3">
                    We'll respond faster than your kid can say "snack time."
                </p>
            </div>
        </div>
    </div>
</div>
@endsection