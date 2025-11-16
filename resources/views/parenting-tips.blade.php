@extends('layouts.app')

@section('title', 'Parenting Tips - Resource Hub')

@section('content')
    <div class="min-h-screen bg-gray-50">
        {{-- Hero Section with Gradient --}}
        <div class="relative bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-800 overflow-hidden">
            {{-- Background Pattern --}}
            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 opacity-10"></div>

            {{-- Floating Elements --}}
            <div class="absolute top-20 left-10 w-20 h-20 bg-white bg-opacity-10 rounded-full blur-xl"></div>
            <div class="absolute top-40 right-20 w-32 h-32 bg-purple-300 bg-opacity-20 rounded-full blur-2xl"></div>
            <div class="absolute bottom-20 left-1/3 w-24 h-24 bg-pink-300 bg-opacity-15 rounded-full blur-xl"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
                <div class="text-center">
                    <div class="mb-8">
                        <span
                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white bg-opacity-20 text-white border border-white border-opacity-30">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            Trusted by 1000+ Parents
                        </span>
                    </div>

                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white mb-6 leading-tight">
                        The Parent
                        <span
                            class="bg-gradient-to-r from-yellow-300 via-orange-300 to-pink-300 bg-clip-text text-transparent">
                            Playbook
                        </span>
                    </h1>

                    <p class="text-xl sm:text-2xl text-gray-200 max-w-4xl mx-auto leading-relaxed mb-8">
                        Your comprehensive guide for raising curious, confident, and capable children
                    </p>

                    <p class="text-lg text-gray-300 max-w-3xl mx-auto mb-12 leading-relaxed">
                        Whether you’re planning your weekend or calming a toddler meltdown in Target, this page has your
                        back. We’ve rounded up tools, printables, and helpful links to make parenting a little easier (and a
                        lot more fun).
                    </p>

                    {{-- <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button class="group relative px-8 py-4 bg-white text-gray-900 rounded-xl font-semibold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                        <span class="relative z-10">Explore Resources</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-pink-500 to-purple-600 opacity-0 group-hover:opacity-100 rounded-xl transition-opacity duration-300"></div>
                    </button>
                    <button class="px-8 py-4 border-2 border-white border-opacity-30 text-white rounded-xl font-semibold backdrop-blur-sm hover:bg-white hover:bg-opacity-10 transition-all duration-300">
                        Join Community
                    </button>
                </div> --}}
                </div>
            </div>

            {{-- Wave separator --}}
            <div class="absolute bottom-0 w-full">
                <svg class="w-full h-12 sm:h-16" fill="currentColor" viewBox="0 0 1440 120"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M0,50 C720,120 720,0 1440,50 L1440,120 L0,120 Z" class="text-gray-50"></path>
                </svg>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

            {{-- Stats Section --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                <div class="text-center p-8 bg-white rounded-2xl shadow-lg border border-gray-100">
                    <div class="text-4xl font-bold text-indigo-600 mb-2">50+</div>
                    <div class="text-gray-600 font-medium">Curated Resources</div>
                </div>
                <div class="text-center p-8 bg-white rounded-2xl shadow-lg border border-gray-100">
                    <div class="text-4xl font-bold text-purple-600 mb-2">1000+</div>
                    <div class="text-gray-600 font-medium">Happy Families</div>
                </div>
                <div class="text-center p-8 bg-white rounded-2xl shadow-lg border border-gray-100">
                    <div class="text-4xl font-bold text-pink-600 mb-2">100%</div>
                    <div class="text-gray-600 font-medium">Free Access</div>
                </div>
            </div>

            {{-- Resource Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">

                {{-- Local Fun Finder --}}
                <div
                    class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <div class="flex items-center mb-6">
                        <div class="relative">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div
                                class="absolute -top-1 -right-0 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Local Fun Finder</h2>
                            <span class="text-sm text-blue-600 font-semibold bg-blue-50 px-3 py-1 rounded-full">5
                                Directories</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">Explore trusted directories to discover family-friendly
                        spots near you.</p>
                    <div class="space-y-3">
                        <a href="https://mommypoppins.com/"
                            class="group/link flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors duration-200">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                <span class="font-medium text-gray-900">Mommy Poppins</span>
                                <span class="text-sm text-gray-500 ml-2">– Things to Do with Kids</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover/link:text-blue-600 group-hover/link:translate-x-1 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                        <a href="https://national.macaronikid.com/"
                            class="group/link flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors duration-200">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                <span class="font-medium text-gray-900">Macaroni Kid</span>
                                <span class="text-sm text-gray-500 ml-2">– Local Event Guides</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover/link:text-blue-600 group-hover/link:translate-x-1 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                        <a href="https://hulafrog.com/"
                            class="group/link flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors duration-200">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                <span class="font-medium text-gray-900">Hulafrog</span>
                                <span class="text-sm text-gray-500 ml-2">– Family Activities & Events</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover/link:text-blue-600 group-hover/link:translate-x-1 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                        <a href="https://pbskids.org/station-finder"
                            class="group/link flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors duration-200">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                <span class="font-medium text-gray-900">PBS KIDS</span>
                                <span class="text-sm text-gray-500 ml-2">– Local Station Search</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover/link:text-blue-600 group-hover/link:translate-x-1 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                        <a href="https://librarytechnology.org/libraries/search"
                            class="group/link flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors duration-200">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                <span class="font-medium text-gray-900">Local Library Lookup Tools</span>
                                <span class="text-sm text-gray-500 ml-2">– Libraries.org</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover/link:text-blue-600 group-hover/link:translate-x-1 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                        {{-- <button class="w-full text-left text-blue-600 font-medium hover:text-blue-800 transition-colors pt-2">
                        + View all directories
                    </button> --}}
                    </div>
                </div>

                {{-- Free Printables Zone --}}
                <div
                    class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <div class="flex items-center mb-6">
                        <div class="relative">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                            <div
                                class="absolute -top-1 -right-0 w-6 h-6 bg-yellow-500 rounded-full flex items-center justify-center">
                                <span class="text-xs font-bold text-white">!</span>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Free Printables Zone</h2>
                            <span class="text-sm text-green-600 font-semibold bg-green-50 px-3 py-1 rounded-full">No
                                Sign-up Required</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">Snag these instant downloads to print at home. Zero
                        sign-up required!</p>
                    <div class="grid grid-cols-1 gap-4">
                        <div
                            class="group/item p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100 hover:border-green-200 transition-all duration-200">
                            <a target="_blank"
                                href="https://drive.google.com/file/d/1iPkXbpv0EwByw3_YBjgT3GV8YcZQJr6L/view?usp=sharing">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-semibold text-gray-900 mb-1">Scavenger Hunt Collection</div>
                                        <div class="text-sm text-gray-600">Indoor & Outdoor versions • PDF format</div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span
                                            class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Popular</span>
                                        <svg class="w-5 h-5 text-green-600 group-hover/item:translate-y-1 transition-transform duration-200"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div
                            class="group/item p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100 hover:border-green-200 transition-all duration-200">
                            <a target="_blank"
                                href="https://drive.google.com/file/d/1G1Bz3xVXqp0C6S6q3XeY4aWcpJbA-yP2/view?usp=sharing">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-semibold text-gray-900 mb-1">Chore Chart Template</div>
                                        <div class="text-sm text-gray-600">Editable & customizable for Kids • PDF format
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span
                                            class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Editable</span>
                                        <svg class="w-5 h-5 text-green-600 group-hover/item:translate-y-1 transition-transform duration-200"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div
                            class="group/item p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100 hover:border-green-200 transition-all duration-200">
                            <a target="_blank"
                                href="https://drive.google.com/file/d/1F3UuBO5MUnFCvWYhWZZRkNzEVsPUjz0K/view?usp=sharing">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-semibold text-gray-900 mb-1">Boredom Buster </div>
                                        <div class="text-sm text-gray-600">Jar Prompts (Cut & Pick Game) • PDF format</div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Cut & Pick
                                            Game</span>
                                        <svg class="w-5 h-5 text-green-600 group-hover/item:translate-y-1 transition-transform duration-200"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div
                            class="group/item p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100 hover:border-green-200 transition-all duration-200">
                            <a target="_blank"
                                href="https://drive.google.com/file/d/1QdZqLSeD0zMgUQEY4KLUdf7Q7Vv3okcs/view?usp=sharing">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-semibold text-gray-900 mb-1">Weekly Activity Calendar </div>
                                        <div class="text-sm text-gray-600">Coloring Version • PDF format</div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Cut & Pick
                                            Game</span>
                                        <svg class="w-5 h-5 text-green-600 group-hover/item:translate-y-1 transition-transform duration-200"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                        {{-- <button class="w-full text-left text-green-600 font-medium hover:text-green-800 transition-colors pt-2">
                        + View all printables
                    </button> --}}
                    </div>
                </div>

                {{-- Event Planning Checklist --}}
                <div
                    class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <div class="flex items-center mb-6">
                        <div class="relative">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                    </path>
                                </svg>
                            </div>
                            <div
                                class="absolute -top-1 -right-0 w-6 h-6 bg-orange-500 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2"> Event Planning Checklist for Kiddos</h2>
                            <span class="text-sm text-purple-600 font-semibold bg-purple-50 px-3 py-1 rounded-full">Party
                                Ready</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">Hosting a playdate, birthday, or family picnic? Use our
                        checklist!</p>
                    <div class="space-y-4">
                        <div class="p-6 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border border-purple-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-semibold text-gray-900">Party Planning Checklist</h3>
                                <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Essential</span>
                            </div>
                            {{-- <p class="text-sm text-gray-600 mb-4">Step-by-step guide with timeline, vendor contacts, and setup instructions.</p> --}}
                            <a href="https://drive.google.com/file/d/1DbZtMv_2TJuQYi5YOkFzKheqTbq2QYlE/view?usp=sharing"
                                class="flex items-center text-purple-600 font-medium hover:text-purple-800 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3"></path>
                                </svg>
                                Download PDF
                            </a>
                        </div>
                        <div class="p-6 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border border-purple-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-semibold text-gray-900">Kid Party Budget Tracker</h3>
                                <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Spreadsheet</span>
                            </div>
                            {{-- <p class="text-sm text-gray-600 mb-4">Keep party costs under control with automated calculations and category tracking.</p> --}}
                            <a href="https://docs.google.com/spreadsheets/d/1YtI4HFxAnFDUFbRB5CXY3wn6wA4E9Fz1/edit?usp=sharing&ouid=115390287024749975547&rtpof=true&sd=true"
                                class="flex items-center text-purple-600 font-medium hover:text-purple-800 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3"></path>
                                </svg>
                                Download Excel
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Parent Picks Library --}}
                <div
                    class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <div class="flex items-center mb-6">
                        <div class="relative">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                    </path>
                                </svg>
                            </div>
                            <div
                                class="absolute -top-1 -right-0 w-6 h-6 bg-pink-500 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Parent Picks Library</h2>
                            <span
                                class="text-sm text-yellow-600 font-semibold bg-yellow-50 px-3 py-1 rounded-full">Community
                                Choice</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">We asked parents in our 4kiddos community what they love
                        and here’s what they said</p>

                    <div class="space-y-6">
                        <div class="p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl border border-yellow-100">
                            <div class="flex items-center mb-3">
                                <span class="text-2xl mr-3">📚</span>
                                <h3 class="font-semibold text-gray-900">Best Books for Littles</h3>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <span class="text-sm font-medium text-gray-900">The Pout-Pout Fish by Deborah
                                        Diesen</span>
                                    <div class="flex text-yellow-400">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <span class="text-sm font-medium text-gray-900">Hair Love by Matthew A. Cherry</span>
                                    <div class="flex text-yellow-400">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg"> <span
                                        class="text-sm font-medium text-gray-900">Ada Twist, Scientist</span>
                                    <div class="flex text-yellow-400"> <svg class="w-4 h-4 fill-current"
                                            viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg> <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg> <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg> <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg> <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg> </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl border border-blue-100">
                            <div class="flex items-center mb-3">
                                <span class="text-2xl mr-3">📱</span>
                                <h3 class="font-semibold text-gray-900">Apps We Actually Like</h3>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <a href="https://learn.khanacademy.org/khan-academy-kids/">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">Khan Academy Kids</span>
                                            <span class="text-xs text-gray-500 block">Free learning app</span>
                                        </div>
                                    </a>
                                    <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Free</span>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <a href="https://www.originatorkids.com/?p=2173">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">Endless Alphabet</span>
                                            <span class="text-xs text-gray-500 block">Great for vocabulary building</span>
                                        </div>
                                    </a>
                                    <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Education</span>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <a href="https://tocaboca.com/apps/toca-life-world/">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">Toca Boca Life World</span>
                                            <span class="text-xs text-gray-500 block">Creative open play</span>
                                        </div>
                                    </a>
                                    <span
                                        class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Creative</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 bg-gradient-to-r from-pink-50 to-rose-50 rounded-xl border border-pink-100">
                            <div class="flex items-center mb-3">
                                <span class="text-2xl mr-3">🎙️</span>
                                <h3 class="font-semibold text-gray-900">Podcasts That Make Us Look Smart</h3>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <a href="https://www.brainson.org/">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">Brains On!</span>
                                            <span class="text-xs text-gray-500 block">Science podcast for curious kids</span>
                                        </div>
                                    </a>
                                    <span
                                        class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Science</span>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <a href="https://www.npr.org/sections/but-why-podcast/">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">But Why</span>
                                            <span class="text-xs text-gray-500 block">A podcast for kids by kids</span>
                                        </div>
                                    </a>
                                    <span class="text-xs text-teal-600 bg-teal-100 px-2 py-1 rounded-full">Q&A</span>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                    <a href="https://www.storypirates.com/podcast">
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">Story Pirates</span>
                                            <span class="text-xs text-gray-500 block">Imaginative tales and music</span>
                                        </div>
                                    </a>
                                    <span
                                        class="text-xs text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">Stories</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Homeschool & Enrichment Directory --}}
                <div
                    class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <div class="flex items-center mb-6">
                        <div class="relative">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <div
                                class="absolute -top-1 -right-0 w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Homeschool & Enrichment Directory</h2>
                            <span
                                class="text-sm text-indigo-600 font-semibold bg-indigo-50 px-3 py-1 rounded-full">Learning
                                Resources</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Whether you’re a full-time homeschooler or just looking for more support, start here.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div
                            class="group/item p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-100 hover:border-indigo-200 transition-all duration-200">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold text-gray-900">HSLDA</h3>
                                <span class="text-xs text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">Legal
                                    Info</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">Homeschool laws by state</p>
                            <a href="https://hslda.org/legal" class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors text-sm">
                                Learn More →
                            </a>
                        </div>
                        <div
                            class="group/item p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-100 hover:border-indigo-200 transition-all duration-200">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold text-gray-900">Outschool</h3>
                                <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Live
                                    Classes</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">Live online enrichment classes</p>
                            <a href="https://outschool.com/" class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors text-sm">
                                Browse Classes →
                            </a>
                        </div>
                        <div
                            class="group/item p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-100 hover:border-indigo-200 transition-all duration-200">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold text-gray-900">Time4Learning</h3>
                                <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Curriculum</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">Homeschool curriculum by grade</p>
                            <a href="https://www.time4learning.com/" class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors text-sm">
                                Explore →
                            </a>
                        </div>
                        <div
                            class="group/item p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-100 hover:border-indigo-200 transition-all duration-200">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold text-gray-900">Khan Academy</h3>
                                <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Free</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">Free courses and activities by age</p>
                            <a href="https://www.khanacademy.org/" class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors text-sm">
                                Start Learning →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Wellness Corner --}}
                <div
                    class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <div class="flex items-center mb-6">
                        <div class="relative">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                    </path>
                                </svg>
                            </div>
                            <div
                                class="absolute -top-1 -right-0 w-6 h-6 bg-rose-500 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Wellness Corner</h2>
                            <span
                                class="text-sm text-emerald-600 font-semibold bg-emerald-50 px-3 py-1 rounded-full">Self-Care</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Gentle reminders and resources to care for YOU and your child's emotional world. 
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl border border-emerald-100">
                            <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                                <span class="text-xl mr-2">🧘‍♀️</span>
                                For Parents
                            </h3>
                            <div class="space-y-3">
                                <a href="https://www.calm.com/">
                                    <div class="p-3 bg-white rounded-lg">
                                        <div class="font-medium text-gray-900">Calm App</div>
                                        <div class="text-sm text-gray-600">Sleep, mindfulness, and moments of peace</div>
                                    </div>
                                </a>
                                <a href="https://themomproject.com/blog">
                                    <div class="p-3 bg-white rounded-lg">
                                        <div class="font-medium text-gray-900">The Mom Project Blog</div>
                                        <div class="text-sm text-gray-600">Career & parenting insights</div>
                                    </div>
                                </a>
                                <a href="https://parentingonpurpose.org/">
                                    <div class="p-3 bg-white rounded-lg">
                                        <div class="font-medium text-gray-900">Parenting on Purpose Podcast</div>
                                        <div class="text-sm text-gray-600">Intentional parenting strategies</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                            <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                                <span class="text-xl mr-2">🧸</span>
                                For Kids
                            </h3>
                            <div class="space-y-3">
                                <a href="https://www.youtube.com/user/CosmicKidsYoga">
                                    <div class="p-3 bg-white rounded-lg">
                                        <div class="font-medium text-gray-900">Cosmic Kids Yoga</div>
                                        <div class="text-sm text-gray-600">Fun yoga adventures on YouTube</div>
                                    </div>
                                </a>
                                <a href="https://www.gonoodle.com/">
                                    <div class="p-3 bg-white rounded-lg">
                                        <div class="font-medium text-gray-900">GoNoodle</div>
                                        <div class="text-sm text-gray-600">Movement & mindfulness activities</div>
                                    </div>
                                </a>
                                <a href="https://pbskids.org/daniel/games/">
                                    <div class="p-3 bg-white rounded-lg">
                                        <div class="font-medium text-gray-900">Daniel Tiger's Feelings Games</div>
                                        <div class="text-sm text-gray-600">Emotional learning through play</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Getting Started Section --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div
                    class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-3xl p-8 sm:p-12 text-center text-white relative overflow-hidden">
                    <div
                        class="absolute top-0 left-0 w-40 h-40 bg-white bg-opacity-10 rounded-full -translate-x-20 -translate-y-20">
                    </div>
                    <div
                        class="absolute bottom-0 right-0 w-32 h-32 bg-white bg-opacity-10 rounded-full translate-x-16 translate-y-16">
                    </div>

                    <div class="relative z-10">
                        <h2 class="text-3xl sm:text-4xl font-bold mb-4">New to 4kiddos? Start Here!</h2>
                        <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
                            Join thousands of parents who trust 4kiddos for family-friendly activities and resources.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center gap-4 mb-8">
                            <a href="{{ route('register.now') }}"
                                class="px-8 py-4 bg-white text-blue-600 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                                Create Your Free Account
                            </a>
                            {{-- <button
                                class="px-8 py-4 border-2 border-white text-white rounded-xl font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300">
                                Browse Getting Started Guide
                            </button> --}}
                        </div>
                        <div class="flex flex-col sm:flex-row justify-center gap-6 text-sm">
                            <a href="https://only4kiddos.com/" class="flex items-center text-blue-100 hover:text-white transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                List an Event or Activity
                            </a>
                            <a href="https://drive.google.com/file/d/1b7ZHeYuHTSaMJ6Gm1T9WyU8e4pIgKDmL/view?usp=sharing" class="flex items-center text-blue-100 hover:text-white transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                How to Use 4kiddos Like a Pro
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer CTA --}}
            <div class="bg-gray-100 py-16">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">
                        Spot something helpful?
                    </h2>
                    <p class="text-gray-600 mb-8">
                        Share this page with a fellow parent — it's too good to gatekeep! And if you have a favorite
                        resource we should feature, send it to us.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                       <button
                            onclick="copyPageUrl()"
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                            Share This Page
                        </button>
                        <a href="mailto:hello@only4kiddos.com"
                            class="px-6 py-3 border border-gray-300 text-gray-900 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                            Suggest a Resource
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <script>
    function copyPageUrl() {
        const url = window.location.href;

        // Copy to clipboard
        navigator.clipboard.writeText(url).then(() => {
            alert("Page URL copied to clipboard!");
        }).catch(err => {
            console.error("Failed to copy: ", err);
            alert("Failed to copy the URL. Please try manually.");
        });
    }
</script>
    @endsection
