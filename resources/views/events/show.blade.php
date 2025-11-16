@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <!-- Hero Section with Improved Visual Appeal -->
    <div class="relative">
        @if ($event->image)
            <div class="h-96 md:h-[36rem] w-full relative">
                <img src="{{ Storage::url($event->image) }}" alt="{{ $event->title }}"
                    class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
            </div>
        @else
            <div class="h-96 bg-gradient-to-br from-indigo-600 to-purple-800 relative">
                <div class="absolute inset-0 bg-pattern opacity-10"></div>
            </div>
        @endif
        
        <!-- Event Header with Enhanced Typography -->
        <div class="absolute bottom-0 left-0 right-0 px-4 py-16 md:px-8 lg:px-12">
            <div class="max-w-7xl mx-auto">
                <div class="flex items-center space-x-2 mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                        {{ $event->category->name }}
                    </span>
                    @if ($event->event_mode)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                            {{ $event->event_mode === 'online' ? 'bg-emerald-100 text-emerald-800' : 
                            ($event->event_mode === 'hybrid' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ ucfirst($event->event_mode) }} Event
                        </span>
                    @endif
                </div>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4 drop-shadow-lg leading-tight">
                    {{ $event->title }}
                </h1>
                <div class="flex flex-wrap gap-y-3 gap-x-6 items-center text-white mt-4">
                    <span class="inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $event->start_date->format('M d, Y - h:i A') }}
                    </span>
                    <span class="inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ $event->venue }}
                    </span>
                    <span class="inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Organized by {{ $event->organizer->name }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content with Improved Layout -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10">
        <!-- Breadcrumb - More subtle and cleaner -->
        <nav class="hidden md:flex items-center text-sm text-gray-500 mb-4">
            <a href="{{ route('events.index') }}" class="hover:text-indigo-600 transition-colors">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('events.index') }}" class="hover:text-indigo-600 transition-colors">Events</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-800 font-medium">{{ $event->title }}</span>
        </nav>
        
        <!-- Content Cards with Enhanced Shadows and Spacing -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Event Information - Larger area with cleaner sections -->
            <div class="lg:col-span-2 space-y-8">
                <!-- About This Event Section -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="p-6 md:p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            About This Event
                        </h2>
                        <div class="prose prose-indigo max-w-none">
                            {!! $event->description !!}
                        </div>
                        
                        @if ($event->max_attendees)
                            <div class="mt-8 p-4 bg-indigo-50 rounded-lg border border-indigo-100 flex items-center">
                                <div class="p-2 bg-indigo-100 rounded-full mr-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Limited Capacity</h4>
                                    <p class="text-gray-600">This event is limited to {{ $event->max_attendees }} attendees maximum</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Organizer Information - Improved card design -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="p-6 md:p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            About the Organizer
                        </h2>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-5">
                                <div class="h-16 w-16 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl">
                                    {{ substr($event->organizer->name, 0, 1) }}
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900">{{ $event->organizer->name }}</h3>
                                <p class="text-gray-600 mt-1">Event organizer</p>
                                {{-- <div class="mt-4">
                                    <a href="#" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg transition-colors text-sm font-medium">
                                        <span>View profile</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Share Section - More modern social sharing -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="p-6 md:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Share this event</h2>
                        <div class="flex flex-wrap gap-3">
                            <a href="https://www.facebook.com/share/1971gVPdVV/" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white transition-colors">
                                <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"></path>
                                </svg>
                                Facebook
                            </a>
                            <a href="https://www.instagram.com/only4kiddos?igsh=MWV0ZjViaWwxcHBsbA==" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-pink-500 hover:bg-pink-600 text-white transition-colors">
                                <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M7.75 2A5.75 5.75 0 002 7.75v8.5A5.75 5.75 0 007.75 22h8.5A5.75 5.75 0 0022 16.25v-8.5A5.75 5.75 0 0016.25 2h-8.5zm0 1.5h8.5A4.25 4.25 0 0120.5 7.75v8.5a4.25 4.25 0 01-4.25 4.25h-8.5a4.25 4.25 0 01-4.25-4.25v-8.5A4.25 4.25 0 017.75 3.5zM12 7a5 5 0 100 10 5 5 0 000-10zm0 1.5a3.5 3.5 0 110 7 3.5 3.5 0 010-7zm5.25-.75a.75.75 0 100 1.5.75.75 0 000-1.5z"></path>
                                </svg>
                                Instagram
                            </a>

                            <a href="mailto:hello@only4kiddos.com" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-green-500 hover:bg-green-600 text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar - Improved ticket section and layout -->
            <div>
                <div class="sticky top-6 space-y-8">
                    <!-- Event Details Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                            <h2 class="text-xl font-bold text-white">Event Details</h2>
                        </div>
                        
                        <div class="p-6 space-y-6">
                            <!-- Date and Time -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0 mr-4">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-indigo-100 text-indigo-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Date and Time</h3>
                                    <p class="text-gray-900 font-medium mt-1">{{ $event->start_date->format('l, F j, Y') }}</p>
                                    <p class="text-gray-600">{{ $event->start_date->format('g:i A') }} - {{ $event->end_date->format('g:i A') }}</p>
                                    <button class="mt-2 text-sm text-indigo-600 hover:text-indigo-800 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Add to calendar
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Location -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0 mr-4">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-indigo-100 text-indigo-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Location</h3>
                                    <p class="text-gray-900 font-medium mt-1">{{ $event->venue }}</p>
                                    <a href="https://maps.google.com/?q={{ urlencode($event->venue) }}" target="_blank" class="mt-2 text-sm text-indigo-600 hover:text-indigo-800 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        View on map
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tickets Card -->
                    @if ($event->tickets->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                            <h2 class="text-xl font-bold text-white">Tickets</h2>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-4">
                                @foreach ($event->tickets as $ticket)
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 hover:border-indigo-300 transition-colors duration-200">
                                    <div class="flex justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $ticket->name }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ $ticket->description }}</p>
                                            @if ($ticket->quantity > 0)
                                            <div class="mt-2">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    {{ $ticket->quantity }} remaining
                                                </span>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <span class="font-semibold text-xl text-gray-900">${{ number_format($ticket->price, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="mt-6">
                                @if(auth()->check())
                                <a href="{{ route('tickets.purchase', $event) }}" class="w-full flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                    </svg>
                                    Get Tickets
                                </a>
                                @else
                                <a href="{{ route('register.now')}}" class="w-full flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                    Register to Purchase Tickets
                                </a>
                                @endif
                            </div>
                            
                            <div class="mt-4 text-center">
                                <a href="#" class="text-sm text-gray-600 hover:text-indigo-600 inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Have questions about tickets?
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Similar Events Mini Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                            <h2 class="text-xl font-bold text-white">Similar Events</h2>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-4">
                                @forelse($sidebarSimilarEvents as $sEvent)
                                <a href="{{ route('events.show', $sEvent) }}" class="group flex items-start hover:bg-gray-50 p-2 rounded-lg transition-colors">
                                    <div class="h-16 w-16 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                        @if($sEvent->image)
                                        <img src="{{ Storage::url($sEvent->image) }}" alt="{{ $sEvent->title }}" class="h-full w-full object-cover">
                                        @else
                                        <div class="h-full w-full bg-gradient-to-br from-{{ ['indigo', 'purple', 'blue', 'teal'][array_rand(['indigo', 'purple', 'blue', 'teal'])] }}-500 to-{{ ['indigo', 'purple', 'blue', 'teal'][array_rand(['indigo', 'purple', 'blue', 'teal'])] }}-600"></div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-sm font-medium text-gray-900 group-hover:text-indigo-600 line-clamp-2">{{ $sEvent->title }}</h3>
                                        <div class="mt-1 flex items-center text-xs text-gray-500">
                                            <span>{{ $sEvent->start_date->format('M d, Y') }}</span>
                                            <span class="mx-1">•</span>
                                            <span class="truncate">{{ $sEvent->venue }}</span>
                                        </div>
                                    </div>
                                </a>
                                @empty
                                <p class="text-sm text-gray-500 text-center py-4">No similar events available</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Upcoming Events Section - Modern card layout -->
        <div class="mt-16 mb-16">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Upcoming Events You Might Like</h2>
                <a href="{{ route('events.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium flex items-center">
                    
                    View all events
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($similarEvents as $similarEvent)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    <a href="{{ route('events.show', $similarEvent) }}">
                        @if($similarEvent->image)
                        <img src="{{ Storage::url($similarEvent->image) }}" alt="{{ $similarEvent->title }}" class="w-full h-48 object-cover">
                        @else
                        <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-purple-600"></div>
                        @endif
                    </a>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">
                            <a href="{{ route('events.show', $similarEvent) }}">{{ $similarEvent->title }}</a>
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $similarEvent->start_date->format('M d, Y - g:i A') }}</p>
                        <p class="text-sm text-gray-500 truncate">{{ $similarEvent->venue }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
