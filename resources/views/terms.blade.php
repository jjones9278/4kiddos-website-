@extends('layouts.app')

@section('title', 'Terms of Service')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-purple-600 via-purple-700 to-pink-600 py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white bg-opacity-10 rounded-full w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                <i class="fas fa-file-contract text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Terms of Service</h1>
            <p class="text-xl text-purple-100 max-w-3xl mx-auto">
                Your trust is important to us. These terms help us create a safe, fun environment for families.
            </p>
            <div class="mt-8 bg-white bg-opacity-10 rounded-lg p-4 inline-block">
                <p class="text-purple-100 text-sm">
                    <i class="far fa-calendar-alt mr-2"></i>
                    Last updated: June 15, 2025
                </p>
            </div>
        </div>
    </section>

    <!-- Table of Contents -->
    <section class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-8 border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-list-ul text-purple-600 mr-3"></i>
                    Table of Contents
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <a href="#acceptance" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            1. Acceptance of Terms
                        </a>
                        <a href="#description" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            2. Service Description
                        </a>
                        <a href="#accounts" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            3. User Accounts
                        </a>
                        <a href="#conduct" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            4. User Conduct
                        </a>
                        <a href="#content" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            5. Content and Listings
                        </a>
                        <a href="#payments" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            6. Payments and Refunds
                        </a>
                    </div>
                    <div class="space-y-3">
                        <a href="#privacy" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            7. Privacy and Safety
                        </a>
                        <a href="#liability" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            8. Limitation of Liability
                        </a>
                        <a href="#intellectual" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            9. Intellectual Property
                        </a>
                        <a href="#termination" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            10. Termination
                        </a>
                        <a href="#governing" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            11. Governing Law
                        </a>
                        <a href="#contact" class="block text-purple-600 hover:text-purple-800 transition-colors duration-200 font-medium">
                            12. Contact Information
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Terms Content -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-8 sm:p-12">
                    
                    <!-- Section 1 -->
                    <div id="acceptance" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-purple-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-handshake text-purple-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">1. Acceptance of Terms</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                Welcome to 4kiddos! By accessing or using our platform, you agree to be bound by these Terms of Service ("Terms"). If you disagree with any part of these terms, please do not use our service.
                            </p>
                            <p class="mb-4">
                                These Terms constitute a legally binding agreement between you and 4kiddos regarding your use of our family-first marketplace for kid-friendly events and activities.
                            </p>
                        </div>
                    </div>

                    <!-- Section 2 -->
                    <div id="description" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-pink-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-child text-pink-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">2. Service Description</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                4kiddos is a marketplace platform that connects families with kid-friendly events, activities, and experiences. We provide:
                            </p>
                            <ul class="list-disc list-inside mb-4 space-y-2">
                                <li>Event discovery and booking services</li>
                                <li>Activity recommendations tailored for families</li>
                                <li>Community features for parents and caregivers</li>
                                <li>Tools for event organizers to list their offerings</li>
                            </ul>
                            <p class="mb-4">
                                We act as an intermediary and do not directly provide the events or activities listed on our platform.
                            </p>
                        </div>
                    </div>

                    <!-- Section 3 -->
                    <div id="accounts" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-purple-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-user-circle text-purple-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">3. User Accounts</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                To access certain features, you must create an account and provide accurate information. You are responsible for:
                            </p>
                            <ul class="list-disc list-inside mb-4 space-y-2">
                                <li>Maintaining the confidentiality of your account credentials</li>
                                <li>All activities that occur under your account</li>
                                <li>Immediately notifying us of any unauthorized use</li>
                                <li>Ensuring all information provided is current and accurate</li>
                            </ul>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-6">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                                    <p class="text-yellow-800 font-medium">
                                        Users must be at least 18 years old to create an account or have parental consent.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4 -->
                    <div id="conduct" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-pink-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-heart text-pink-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">4. User Conduct</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                4kiddos is built on creating a safe, positive environment for families. You agree not to:
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                    <h4 class="font-semibold text-red-800 mb-2">Prohibited Activities</h4>
                                    <ul class="list-disc list-inside text-red-700 space-y-1 text-sm">
                                        <li>Post inappropriate content</li>
                                        <li>Harass other users</li>
                                        <li>Share false information</li>
                                        <li>Violate others' privacy</li>
                                        <li>Engage in illegal activities</li>
                                    </ul>
                                </div>
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <h4 class="font-semibold text-green-800 mb-2">We Encourage</h4>
                                    <ul class="list-disc list-inside text-green-700 space-y-1 text-sm">
                                        <li>Respectful communication</li>
                                        <li>Honest reviews and feedback</li>
                                        <li>Community support</li>
                                        <li>Family-friendly content</li>
                                        <li>Accurate event information</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 5 -->
                    <div id="content" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-purple-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-images text-purple-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">5. Content and Listings</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                Event organizers are responsible for the accuracy of their listings. All content must be:
                            </p>
                            <ul class="list-disc list-inside mb-4 space-y-2">
                                <li>Truthful and not misleading</li>
                                <li>Appropriate for a family audience</li>
                                <li>Compliant with local laws and regulations</li>
                                <li>Respectful of intellectual property rights</li>
                            </ul>
                            <p class="mb-4">
                                We reserve the right to remove content that violates these guidelines or our community standards.
                            </p>
                        </div>
                    </div>

                    <!-- Section 6 -->
                    <div id="payments" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-pink-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-credit-card text-pink-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">6. Payments and Refunds</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                Payment terms vary by event organizer. Generally:
                            </p>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                                <h4 class="font-semibold text-blue-800 mb-3">Payment Processing</h4>
                                <ul class="list-disc list-inside text-blue-700 space-y-2">
                                    <li>Payments are processed securely through our trusted partners</li>
                                    <li>Service fees may apply to transactions</li>
                                    <li>Refund policies are determined by individual event organizers</li>
                                    <li>Disputes should be resolved directly with event organizers first</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Section 7 -->
                    <div id="privacy" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-purple-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">7. Privacy and Safety</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                Your privacy and your family's safety are our top priorities. Please review our Privacy Policy for detailed information about how we collect, use, and protect your data.
                            </p>
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                                <h4 class="font-semibold text-purple-800 mb-3">Safety Measures</h4>
                                <p class="text-purple-700">
                                    We implement various security measures, but users are ultimately responsible for their own safety and the safety of their children when attending events found through our platform.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 8 -->
                    <div id="liability" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-pink-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-balance-scale text-pink-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">8. Limitation of Liability</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                4kiddos acts as a platform connecting families with event organizers. We are not responsible for:
                            </p>
                            <ul class="list-disc list-inside mb-4 space-y-2">
                                <li>The quality, safety, or legality of listed events</li>
                                <li>Actions or omissions of event organizers</li>
                                <li>Disputes between users and event organizers</li>
                                <li>Any injuries or damages that may occur during events</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Section 9 -->
                    <div id="intellectual" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-purple-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-copyright text-purple-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">9. Intellectual Property</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                The 4kiddos platform, including its design, functionality, and content, is protected by intellectual property laws. Users retain rights to their own content but grant us a license to use it on our platform.
                            </p>
                        </div>
                    </div>

                    <!-- Section 10 -->
                    <div id="termination" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-pink-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-door-open text-pink-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">10. Termination</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                Either party may terminate this agreement at any time. We reserve the right to suspend or terminate accounts that violate these Terms or engage in harmful behavior.
                            </p>
                        </div>
                    </div>

                    <!-- Section 11 -->
                    <div id="governing" class="mb-12">
                        <div class="flex items-center mb-6">
                            <div class="bg-purple-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-gavel text-purple-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">11. Governing Law</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-4">
                                These Terms are governed by the laws of [Your Jurisdiction]. Any disputes will be resolved through binding arbitration or in the courts of [Your Jurisdiction].
                            </p>
                        </div>
                    </div>

                    <!-- Section 12 -->
                    <div id="contact" class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="bg-pink-100 rounded-lg p-3 mr-4">
                                <i class="fas fa-envelope text-pink-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">12. Contact Information</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            <p class="mb-6">
                                If you have questions about these Terms of Service, please contact us:
                            </p>
                            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <h4 class="font-semibold text-gray-800 mb-2">Email Support</h4>
                                        <p class="text-purple-600">hello@only4kiddos.com</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-800 mb-2">General Inquiries</h4>
                                        {{-- <p class="text-purple-600">hello@only4kiddos.com</p> --}}
                                        <a href="{{ route('sales.contact')}}" class="inline-flex items-center text-base font-medium text-purple-600 transition-colors duration-200">
                                            Contact Sales Team
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-purple-600 to-pink-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Ready to Start Your Family Adventure?</h2>
            <p class="text-xl text-purple-100 mb-8">
                Join thousands of families discovering amazing kid-friendly events in their area.
            </p>
            <a href="/events" class="inline-flex items-center px-8 py-3 border border-transparent rounded-xl text-base font-medium text-purple-600 bg-white hover:bg-gray-50 transition-colors duration-200 shadow-lg">
                <i class="fas fa-search mr-2"></i>
                Find Events Near You
            </a>
        </div>
    </section>
@endsection
