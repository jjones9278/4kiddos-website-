@extends('layouts.app')
@section('content')
 <div class="relative bg-gray-900 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img src="/api/placeholder/1920/600" alt="Kids playing at event" 
                 class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-700 to-indigo-700"></div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                {{-- <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div> --}}
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4 drop-shadow-lg">Contact Us</h1>
                <p class="text-xl text-gray-100 max-w-3xl mx-auto drop-shadow-sm">
                    Got a question? Want to say hi? We’d love to hear from you!
                </p>
            </div>
        </div>
    </div>
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        {{-- <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Contact Us</h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Got a question? Want to say hi? We’d love to hear from you! --}}
                {{-- Ready to transform your event management? Connect with our sales experts to discover how our platform can elevate your events.
            </p>
        </div> --}}

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Contact Form Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-8 py-10">
                        <h2 class="text-2xl font-semibold text-gray-900 mb-8">Send us a message</h2>
                        
                        <form action="{{ route('sales.contact.submit') }}" method="POST" class="space-y-8">
                            @csrf
                            
                            <!-- Success Message -->
                            @if(session('success'))
                            <div class="rounded-lg bg-green-50 p-4 border border-green-200">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Two-column grid for form fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name Field -->
                                <div class="form-group">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           name="name" 
                                           id="name" 
                                           value="{{ old('name') }}" 
                                           required
                                           class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition-all duration-200"
                                           placeholder="Enter your full name">
                                    @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email Field -->
                                <div class="form-group">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" 
                                           name="email" 
                                           id="email" 
                                           value="{{ old('email') }}" 
                                           required
                                           class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition-all duration-200"
                                           placeholder="you@company.com">
                                    @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Company Field -->
                                <div class="form-group">
                                    <label for="company" class="block text-sm font-medium text-gray-700 mb-2">
                                        Company Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           name="company" 
                                           id="company" 
                                           value="{{ old('company') }}" 
                                           required
                                           class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition-all duration-200"
                                           placeholder="Your company name">
                                    @error('company')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Phone Field -->
                                <div class="form-group">
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                    <input type="tel" 
                                           name="phone" 
                                           id="phone" 
                                           value="{{ old('phone') }}"
                                           class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition-all duration-200"
                                           placeholder="(555) 123-4567">
                                    @error('phone')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Interest Field -->
                                <div class="form-group">
                                    <label for="interest" class="block text-sm font-medium text-gray-700 mb-2">I'm interested in</label>
                                    <select name="interest" 
                                            id="interest"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition-all duration-200">
                                        <option value="">Select your interest</option>
                                        <option value="event_management" {{ old('interest') == 'event_management' ? 'selected' : '' }}>Event Management</option>
                                        <option value="ticketing" {{ old('interest') == 'ticketing' ? 'selected' : '' }}>Ticketing Solution</option>
                                        <option value="attendee_management" {{ old('interest') == 'attendee_management' ? 'selected' : '' }}>Attendee Management</option>
                                        <option value="payment_processing" {{ old('interest') == 'payment_processing' ? 'selected' : '' }}>Payment Processing</option>
                                        <option value="enterprise_solution" {{ old('interest') == 'enterprise_solution' ? 'selected' : '' }}>Enterprise Solution</option>
                                        <option value="other" {{ old('interest') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('interest')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Event Size Field -->
                                <div class="form-group">
                                    <label for="event_size" class="block text-sm font-medium text-gray-700 mb-2">Expected Event Size</label>
                                    <select name="event_size" 
                                            id="event_size"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition-all duration-200">
                                        <option value="">Select event size</option>
                                        <option value="small" {{ old('event_size') == 'small' ? 'selected' : '' }}>Small (< 100 attendees)</option>
                                        <option value="medium" {{ old('event_size') == 'medium' ? 'selected' : '' }}>Medium (100-500 attendees)</option>
                                        <option value="large" {{ old('event_size') == 'large' ? 'selected' : '' }}>Large (500-1000 attendees)</option>
                                        <option value="enterprise" {{ old('event_size') == 'enterprise' ? 'selected' : '' }}>Enterprise (1000+ attendees)</option>
                                    </select>
                                    @error('event_size')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Message Field - Full width -->
                            <div class="form-group">
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Message <span class="text-red-500">*</span>
                                </label>
                                <textarea name="message" 
                                          id="message" 
                                          rows="5" 
                                          required
                                          class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent transition-all duration-200 resize-none"
                                          placeholder="Tell us about your event management needs...">{{ old('message') }}</textarea>
                                @error('message')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Consent Checkbox -->
                            <div class="form-group">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="consent" 
                                               name="consent" 
                                               type="checkbox" 
                                               required
                                               class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 transition-colors duration-200">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="consent" class="text-gray-700">
                                            I agree to the <a href="#" class="text-blue-600 hover:text-blue-700 font-medium underline">Privacy Policy</a> and consent to being contacted about my inquiry.
                                        </label>
                                    </div>
                                </div>
                                @error('consent')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-4">
                                <button type="submit"
                                        class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-6 rounded-lg font-semibold text-base focus:ring-4 focus:ring-blue-200 focus:outline-none transition-all duration-200 transform hover:scale-105">
                                    Submit Inquiry
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 h-full">
                    <div class="px-8 py-10">
                        <h2 class="text-2xl font-semibold text-gray-900 mb-8">Contact Information</h2>
                        
                        <div class="space-y-8">
                            <!-- Email -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Email</h3>
                                    <p class="text-gray-600 mt-1">hello@only4kiddos.com</p>
                                    <p class="text-sm text-gray-500 mt-1">For sales inquiries</p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Phone</h3>
                                    <p class="text-gray-600 mt-1">(770) 374-6228</p>
                                    <p class="text-sm text-gray-500 mt-1">Mon-Fri 9am to 6pm</p>
                                </div>
                            </div>

                            <!-- Office -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                        <svg class="h-6 w-6 text-orange-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Office</h3>
                                    <p class="text-gray-600">1935 S HURSTBOURNE PARKWAY</p>
                                    <p class="text-gray-600">LOUISVILLE  KY 40220</p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ Link -->
                        <div class="mt-10 pt-8 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Need Quick Answers?</h3>
                            <p class="text-gray-600 text-sm">
                                Check our comprehensive FAQ section for instant solutions to common questions.
                            </p>
                            <a href="{{ route('faq')}}" class="inline-flex items-center mt-3 text-blue-600 hover:text-blue-700 font-medium text-sm">
                                Visit FAQ Page
                                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Social Media -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Connect With Us</h3>
                            <div class="flex space-x-4">
                                <a href="https://www.facebook.com/share/1971gVPdVV/" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-blue-100 transition-colors duration-200">
                                    <svg class="h-5 w-5 text-gray-600 hover:text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                                <a href="https://www.instagram.com/only4kiddos?igsh=MWV0ZjViaWwxcHBsbA==" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-pink-100 transition-colors duration-200">
                                    <svg class="h-5 w-5 text-gray-600 hover:text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                                    </svg>
                                </a>

                                <a href="https://www.pinterest.com/only4kiddos/" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-red-100 transition-colors duration-200">
                                    <svg class="h-5 w-5 text-gray-600 hover:text-red-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 2C6.477 2 2 6.477 2 12c0 4.284 2.721 7.94 6.51 9.343-.09-.794-.17-2.012.035-2.881.186-.802 1.195-5.111 1.195-5.111s-.304-.61-.304-1.511c0-1.414.82-2.47 1.84-2.47.868 0 1.287.652 1.287 1.434 0 .874-.556 2.18-.843 3.392-.24 1.015.509 1.841 1.507 1.841 1.81 0 3.2-1.908 3.2-4.658 0-2.439-1.754-4.147-4.26-4.147-2.905 0-4.611 2.176-4.611 4.428 0 .875.336 1.815.755 2.324a.304.304 0 01.07.29c-.077.319-.247 1.015-.28 1.157-.043.184-.14.224-.323.136-1.203-.563-1.955-2.33-1.955-3.751 0-3.05 2.218-5.857 6.4-5.857 3.356 0 5.96 2.393 5.96 5.588 0 3.327-2.097 6.01-5.005 6.01-1.008 0-1.958-.524-2.28-1.14l-.619 2.354c-.223.85-.828 1.915-1.234 2.566A10.001 10.001 0 1012 2z"/>
                                    </svg>
                                </a>

                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
