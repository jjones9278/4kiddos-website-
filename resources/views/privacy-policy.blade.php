@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-purple-600 via-purple-700 to-pink-600 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            {{-- <div class="bg-white bg-opacity-80 backdrop-blur-sm rounded-2xl p-8 shadow-lg"> --}}
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full mb-6">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
                <h1 class="text-4xl sm:text-5xl font-bold text-gray-100 mb-4">Privacy Policy</h1>
                <p class="text-xl text-gray-100 mb-6">Your privacy and your family's safety are our top priorities</p>
                <div class="text-sm text-gray-200">
                    <p>Last updated: <span class="font-medium">January 15, 2025</span></p>
                </div>
                <div class="mt-8 bg-white bg-opacity-10 rounded-lg p-4 inline-block">
                    <p class="text-purple-100 text-sm">
                        <i class="far fa-calendar-alt mr-2"></i>
                        Last updated: January 15, 2025
                    </p>
                </div>
            {{-- </div> --}}
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Table of Contents -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-12">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-list-ul text-purple-500 mr-3"></i>
                Table of Contents
            </h2>
            <nav class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <a href="#overview" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">1. Overview</a>
                <a href="#information-we-collect" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">2. Information We Collect</a>
                <a href="#how-we-use" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">3. How We Use Your Information</a>
                <a href="#information-sharing" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">4. Information Sharing</a>
                <a href="#data-security" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">5. Data Security</a>
                <a href="#childrens-privacy" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">6. Children's Privacy</a>
                <a href="#your-rights" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">7. Your Rights</a>
                <a href="#contact-us" class="text-purple-600 hover:text-purple-800 hover:underline transition-colors duration-200">8. Contact Us</a>
            </nav>
        </div>

        <!-- Privacy Policy Content -->
        <div class="space-y-12">
            <!-- Overview -->
            <section id="overview" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-purple-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-eye text-purple-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">1. Overview</h2>
                </div>
                <div class="prose prose-lg max-w-none text-gray-700">
                    <p class="text-lg leading-relaxed mb-4">
                        Welcome to 4kiddos! We understand that as parents, caregivers, and family members, your privacy and your children's safety are paramount. This Privacy Policy explains how we collect, use, protect, and share information when you use our family-first marketplace platform.
                    </p>
                    <p class="leading-relaxed">
                        At 4kiddos, we believe in transparency and want you to feel confident about how your personal information is handled. We are committed to protecting your privacy while helping you discover amazing kid-friendly events and activities in your community.
                    </p>
                </div>
            </section>

            <!-- Information We Collect -->
            <section id="information-we-collect" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-pink-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-database text-pink-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">2. Information We Collect</h2>
                </div>
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-user-circle text-purple-500 mr-2"></i>
                            Personal Information
                        </h3>
                        <ul class="space-y-2 text-gray-700">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Name and contact information (email, phone number)</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Location information (city, zip code) to show relevant events</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Account preferences and settings</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Payment information (processed securely through third-party providers)</li>
                        </ul>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-chart-line text-purple-500 mr-2"></i>
                            Usage Information
                        </h3>
                        <ul class="space-y-2 text-gray-700">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>How you interact with our platform and services</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Events you view, bookmark, or attend</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Search queries and filters you use</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Device information and technical data</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- How We Use Your Information -->
            <section id="how-we-use" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-purple-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-cogs text-purple-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">3. How We Use Your Information</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg p-6 border border-purple-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-heart text-red-500 mr-2"></i>
                            Personalization
                        </h3>
                        <p class="text-gray-700">Recommend events and activities that match your family's interests and location.</p>
                    </div>
                    
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-6 border border-blue-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-envelope text-blue-500 mr-2"></i>
                            Communication
                        </h3>
                        <p class="text-gray-700">Send you updates about events, booking confirmations, and important service announcements.</p>
                    </div>
                    
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg p-6 border border-green-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                            Safety & Security
                        </h3>
                        <p class="text-gray-700">Protect our platform from fraud, abuse, and ensure a safe environment for families.</p>
                    </div>
                    
                    <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-lg p-6 border border-yellow-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-chart-bar text-yellow-500 mr-2"></i>
                            Improvement
                        </h3>
                        <p class="text-gray-700">Analyze usage patterns to improve our services and develop new family-friendly features.</p>
                    </div>
                </div>
            </section>

            <!-- Information Sharing -->
            <section id="information-sharing" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-pink-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-share-alt text-pink-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">4. Information Sharing</h2>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-red-800 mb-2 flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                        Important: We Never Sell Your Data
                    </h3>
                    <p class="text-red-700">4kiddos does not sell, rent, or trade your personal information to third parties for marketing purposes.</p>
                </div>
                
                <div class="space-y-4">
                    <div class="border-l-4 border-purple-500 pl-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Event Organizers</h4>
                        <p class="text-gray-700">When you book an event, we share necessary information (name, contact details) with the event organizer to facilitate your attendance.</p>
                    </div>
                    
                    <div class="border-l-4 border-pink-500 pl-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Service Providers</h4>
                        <p class="text-gray-700">We work with trusted partners for payment processing, email delivery, and other essential services, all bound by strict confidentiality agreements.</p>
                    </div>
                    
                    <div class="border-l-4 border-blue-500 pl-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Legal Requirements</h4>
                        <p class="text-gray-700">We may disclose information when required by law or to protect the safety and security of our users, particularly children.</p>
                    </div>
                </div>
            </section>

            <!-- Data Security -->
            <section id="data-security" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-green-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-lock text-green-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">5. Data Security</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="text-center">
                        <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-certificate text-green-600 text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">SSL Encryption</h4>
                        <p class="text-sm text-gray-600">All data transmitted between your device and our servers is encrypted.</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-server text-blue-600 text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Secure Storage</h4>
                        <p class="text-sm text-gray-600">Your data is stored on secure servers with multiple layers of protection.</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-user-shield text-purple-600 text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Access Control</h4>
                        <p class="text-sm text-gray-600">Only authorized personnel have access to your personal information.</p>
                    </div>
                </div>
                <div class="bg-blue-50 rounded-lg p-6">
                    <p class="text-blue-800 font-medium">
                        <i class="fas fa-info-circle mr-2"></i>
                        While we implement industry-standard security measures, no system is 100% secure. We continuously monitor and update our security practices to protect your family's information.
                    </p>
                </div>
            </section>

            <!-- Children's Privacy -->
            <section id="childrens-privacy" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-yellow-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-child text-yellow-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">6. Children's Privacy</h2>
                </div>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2 flex items-center">
                        <i class="fas fa-heart text-red-500 mr-2"></i>
                        Our Commitment to Children's Safety
                    </h3>
                    <p class="text-yellow-800">Protecting children's privacy is at the core of everything we do at 4kiddos.</p>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-ban text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">No Direct Collection from Children</h4>
                            <p class="text-gray-700">We do not knowingly collect personal information directly from children under 13. Our platform is designed for adults to find family-friendly activities.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-pink-100 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-user-friends text-pink-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Parental Control</h4>
                            <p class="text-gray-700">Parents and guardians have full control over their account and any information shared about their children through our platform.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-trash-alt text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Data Removal</h4>
                            <p class="text-gray-700">If we discover that we have collected information from a child under 13, we will delete that information immediately.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Your Rights -->
            <section id="your-rights" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-blue-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-balance-scale text-blue-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">7. Your Rights</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="flex items-center p-4 bg-purple-50 rounded-lg">
                            <i class="fas fa-eye text-purple-600 mr-3"></i>
                            <span class="font-medium text-gray-900">Access your data</span>
                        </div>
                        
                        <div class="flex items-center p-4 bg-pink-50 rounded-lg">
                            <i class="fas fa-edit text-pink-600 mr-3"></i>
                            <span class="font-medium text-gray-900">Update your information</span>
                        </div>
                        
                        <div class="flex items-center p-4 bg-red-50 rounded-lg">
                            <i class="fas fa-trash-alt text-red-600 mr-3"></i>
                            <span class="font-medium text-gray-900">Delete your account</span>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center p-4 bg-green-50 rounded-lg">
                            <i class="fas fa-download text-green-600 mr-3"></i>
                            <span class="font-medium text-gray-900">Export your data</span>
                        </div>
                        
                        <div class="flex items-center p-4 bg-yellow-50 rounded-lg">
                            <i class="fas fa-ban text-yellow-600 mr-3"></i>
                            <span class="font-medium text-gray-900">Opt-out of communications</span>
                        </div>
                        
                        <div class="flex items-center p-4 bg-blue-50 rounded-lg">
                            <i class="fas fa-question-circle text-blue-600 mr-3"></i>
                            <span class="font-medium text-gray-900">Ask questions</span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 p-6 bg-gradient-to-r from-purple-100 to-pink-100 rounded-lg">
                    <p class="text-gray-800 font-medium">
                        <i class="fas fa-info-circle text-purple-600 mr-2"></i>
                        To exercise any of these rights, simply contact us using the information below. We'll respond within 30 days.
                    </p>
                </div>
            </section>

            <!-- Contact Us -->
            <section id="contact-us" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-purple-100 rounded-lg p-3 mr-4">
                        <i class="fas fa-envelope text-purple-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">8. Contact Us</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Privacy Questions?</h3>
                        <p class="text-gray-700 mb-6">We're here to help! If you have any questions about this Privacy Policy or how we handle your information, please don't hesitate to reach out.</p>
                        
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-purple-500 mr-3"></i>
                                <span class="text-gray-700">hello@only4kiddos.com</span>
                            </div>
                            
                            <div class="flex items-center">
                                <i class="fas fa-phone text-purple-500 mr-3"></i>
                                <span class="text-gray-700">(770) 374-6228</span>
                            </div>
                            
                            <div class="flex items-start">
                                <i class="fas fa-map-marker-alt text-purple-500 mr-3 mt-1"></i>
                                <div class="text-gray-700">
                                    <p>Louisville ky 40018</p>
                                    <p>North San Francisco</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Response Promise</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-clock text-green-500 mr-3"></i>
                                <span class="text-gray-700">We respond within 24 hours</span>
                            </div>
                            
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                                <span class="text-gray-700">Privacy concerns get priority</span>
                            </div>
                            
                            <div class="flex items-center">
                                <i class="fas fa-heart text-red-500 mr-3"></i>
                                <span class="text-gray-700">Family-friendly support team</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Updates Notice -->
        {{-- <div class="mt-12 bg-gradient-to-r from-purple-100 to-pink-100 rounded-xl p-8 text-center">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Stay Updated</h3>
            <p class="text-gray-700 mb-4">We may update this Privacy Policy from time to time. When we do, we'll notify you via email and update the "Last Updated" date above.</p>
            <div class="inline-flex items-center text-sm text-purple-700 font-medium">
                <i class="fas fa-bell mr-2"></i>
                We'll always give you 30 days notice of any significant changes
            </div>
        </div> --}}
    </div>
@endsection
