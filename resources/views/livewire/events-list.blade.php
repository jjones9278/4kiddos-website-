<div>
    <div
        class="px-4 relative h-screen min-h-[600px] md:min-h-[800px] overflow-hidden bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900 pb-12 md:pb-0">
        <!-- Background Pattern -->
        <div class="absolute inset-0">
            <svg class="absolute inset-0 h-full w-full" preserveAspectRatio="xMidYMid slice" viewBox="0 0 1200 800">
                <defs>
                    <pattern id="beams" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M20 0L20 40" stroke="rgba(255,255,255,0.05)" stroke-width="2" />
                        <path d="M0 20L40 20" stroke="rgba(255,255,255,0.05)" stroke-width="2" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#beams)" />
            </svg>
        </div>

        <!-- Background Image with Overlay -->
        <!-- <div class="absolute inset-0">
            <img src="/api/placeholder/1920/1080" alt="Children playing" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-900/50 via-indigo-900/60 to-pink-900/40"></div>
        </div> -->

        <!-- Floating Geometric Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 left-10 w-32 h-32 bg-yellow-400/10 rounded-full blur-2xl animate-pulse"></div>
            <div class="absolute top-1/3 right-20 w-24 h-24 bg-pink-400/15 rounded-full blur-xl animate-pulse"
                style="animation-delay: 1s;"></div>
            <div class="absolute bottom-1/3 left-1/4 w-40 h-40 bg-purple-400/10 rounded-full blur-3xl animate-pulse"
                style="animation-delay: 2s;"></div>
            <div class="absolute bottom-1/4 right-1/3 w-28 h-28 bg-indigo-400/15 rounded-full blur-xl animate-pulse"
                style="animation-delay: 0.5s;"></div>
        </div>

        <!-- Main Content -->
        <div class="relative z-10 h-full flex items-center justify-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-4xl text-center md:text-left">
                    <!-- Badge -->
                    <div class="mb-6 md:mb-8 animate-fade-in">
                        <div
                            class="inline-flex items-center px-4 py-2 rounded-full bg-yellow-400/90 text-yellow-900 font-semibold text-sm backdrop-blur-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                </path>
                            </svg>
                            Kids Events & Activities
                        </div>
                    </div>

                    <!-- Main Headline -->
                    <h1
                        class="text-4xl sm:text-5xl md:text-7xl lg:text-8xl font-bold tracking-tight text-white mb-4 md:mb-6 leading-tight animate-slide-up">
                        Find the Fun. <br class="hidden sm:block">
                        Book the Joy. <br class="hidden sm:block">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-400">Make
                            the Memories.</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-xl sm:text-2xl text-purple-100 max-w-3xl mb-6 md:mb-10 leading-relaxed animate-slide-up"
                        style="animation-delay: 0.2s;">
                        Thousands of parents are discovering local events, classes, and playdates all in one magical
                        place made just for kids.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-center md:justify-start animate-slide-up" style="animation-delay: 0.4s;">
                        <a href="#featureEvents"
                            class="group inline-flex items-center justify-center px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white text-lg font-semibold rounded-2xl shadow-lg hover:from-purple-700 hover:to-pink-700 transform hover:scale-105 hover:shadow-xl transition-all duration-300">
                            <svg class="w-5 h-5 mr-2 group-hover:animate-pulse" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Search Events Near You
                        </a>

                        <a href="{{ route('register.now') }}"
                            class="inline-flex items-center justify-center px-6 py-2 border-2 border-white/80 text-white text-lg font-semibold rounded-2xl backdrop-blur-sm hover:bg-white/10 hover:border-white transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                            Register Now
                        </a>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="mt-4 md:mt-6 sm:mt-12 lg:mt-16 animate-slide-up" style="animation-delay: 0.6s;">
                        <div class="flex flex-col sm:flex-row items-center justify-center md:justify-start space-y-2 sm:space-y-0 sm:space-x-8 text-purple-200/80">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-sm font-medium">1000+ Events</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-sm font-medium">Parent Verified</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-sm font-medium">Easy Booking</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute -bottom-10 md:bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                <div class="w-6 h-10 md:w-8 md:h-12 border-2 border-white/50 rounded-full flex justify-center">
                    <div class="w-1 h-3 bg-white/70 rounded-full mt-2 animate-pulse"></div>
                </div>
            </div>
        </div>

        <!-- Modern Floating Elements (Bottom Right) -->
        <div class="absolute bottom-10 right-10 hidden lg:block pointer-events-none">
            <div class="relative">
                <div class="absolute w-20 h-20 bg-red-500/20 rounded-2xl rotate-12 animate-pulse"></div>
                <div class="absolute w-16 h-16 bg-green-500/20 rounded-full transform translate-x-8 -translate-y-4 rotate-45 animate-pulse"
                    style="animation-delay: 0.5s;"></div>
                <div class="absolute w-12 h-12 bg-yellow-500/20 rounded-2xl transform translate-x-4 translate-y-8 -rotate-12 animate-pulse"
                    style="animation-delay: 1s;"></div>
                <div class="absolute w-14 h-14 bg-blue-500/20 rounded-full transform -translate-x-4 translate-y-4 rotate-45 animate-pulse"
                    style="animation-delay: 1.5s;"></div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slide-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.8s ease-out forwards;
        }

        .animate-slide-up {
            animation: slide-up 0.8s ease-out forwards;
        }
    </style>



    <section
        class="relative overflow-hidden py-20 lg:py-28 bg-gradient-to-br from-slate-50 via-purple-50/40 to-pink-50/40">
        <!-- Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-purple-200/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -right-40 w-[500px] h-[500px] bg-pink-200/20 rounded-full blur-3xl"></div>
            <div class="absolute top-1/4 right-1/4 w-40 h-40 bg-indigo-200/15 rounded-full blur-2xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header Section -->
            <div class="text-center mb-16">
                <!-- Icon Container -->
                <div class="inline-flex items-center justify-center mb-8">
                    <div class="relative">
                        <div
                            class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <div
                            class="absolute -bottom-2 -right-2 w-6 h-6 bg-pink-400 rounded-full border-4 border-white">
                        </div>
                    </div>
                </div>

                <!-- Main Heading -->
                <h2 class="text-3xl sm:text-6xl lg:text-7xl font-bold text-gray-900 mb-6 tracking-tight">
                    What Is <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">4kiddos</span>?
                </h2>

                <!-- Decorative Line -->
                <div class="w-24 h-1 bg-gradient-to-r from-purple-500 to-pink-500 mx-auto mb-8 rounded-full"></div>

                <!-- Subtitle -->
                <h3 class="text-1xl px-4 md:text-2xl font-semibold text-purple-700 max-w-4xl mx-auto leading-relaxed">
                    Because Raising Kids Shouldn't Mean Missing Out on the Fun
                </h3>
            </div>

            <!-- Main Content -->
            <div class="max-w-5xl mx-auto mb-16">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Left Column - Text Content -->
                    <div class="space-y-8">
                        <div class="relative">
                            <div
                                class="absolute -left-4 top-0 w-1 h-full bg-gradient-to-b from-purple-400 to-pink-400 rounded-full opacity-30">
                            </div>
                            <div class="pl-8 space-y-6">
                                <div class="flex flex-col md:flex-row items-center md:items-start text-center md:text-left space-y-4 md:space-y-0 md:space-x-4">
                                    <div
                                        class="w-16 h-16 md:w-12 md:h-12 bg-purple-100 rounded-2xl flex items-center justify-center md:flex-shrink-0">
                                        <svg class="w-8 h-8 md:w-6 md:h-6 text-purple-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                            </path>
                                        </svg>
                                    </div>
                                    <p class="text-lg text-gray-700 leading-relaxed">
                                        At <span class="font-semibold text-purple-700">4kiddos</span>, play is
                                        powerful. That's why we built a family-first marketplace that helps you find
                                        your city's best kid-friendly events, activities, and experiences all in just a
                                        few taps.
                                    </p>
                                </div>

                                <div class="flex flex-col md:flex-row items-center md:items-start text-center md:text-left space-y-4 md:space-y-0 md:space-x-4">
                                    <div
                                        class="w-16 h-16 md:w-12 md:h-12 bg-pink-100 rounded-2xl flex items-center justify-center md:flex-shrink-0">
                                        <svg class="w-8 h-8 md:w-6 md:h-6 text-pink-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <p class="text-lg text-gray-700 leading-relaxed">
                                        Whether you're a busy parent planning the weekend, a caregiver looking for
                                        weekday fun, or a grandparent ready to make memories, <span
                                            class="font-semibold text-purple-700">4kiddos</span> is your go-to for
                                        everything from ballet to block parties.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - CTA Card -->
                    <div class="relative px-4">
                        <div
                            class="bg-white rounded-3xl p-8 lg:p-10 shadow-lg border border-gray-100 relative overflow-hidden">
                            <!-- Decorative Background -->
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-purple-50/50 to-pink-50/50 rounded-3xl">
                            </div>
                            <div class="absolute -top-20 -right-20 w-40 h-40 bg-purple-200/30 rounded-full blur-2xl">
                            </div>
                            <div class="absolute -bottom-20 -left-20 w-32 h-32 bg-pink-200/30 rounded-full blur-2xl">
                            </div>

                            <div class="relative">
                                <!-- Icon -->
                                <div class="flex justify-center mb-6">
                                    <div
                                        class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center">
                                        <svg class="w-8 h-8 text-pink-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Main Message -->
                                <h4 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 text-center">
                                    Less scrolling. More smiling.
                                </h4>

                                <div
                                    class="w-16 h-1 bg-gradient-to-r from-purple-500 to-pink-500 mx-auto mb-6 rounded-full">
                                </div>

                                <p class="text-xl font-semibold text-purple-700 text-center mb-8">
                                    Let's turn today into an adventure.
                                </p>

                                <!-- CTA Button -->
                                <div class="text-center">
                                    <a href="#featureEvents"
                                        class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-2xl shadow-lg hover:from-purple-700 hover:to-pink-700 transform hover:scale-105 transition-all duration-300 hover:shadow-xl">
                                        <span>Discover Events</span>
                                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust Indicators -->
            <div class="px-4 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center group">
                    <div
                        class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition-colors duration-300">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-900 text-lg mb-2">Local Events</h4>
                    <p class="text-gray-600">In your neighborhood</p>
                </div>

                <div class="text-center group">
                    <div
                        class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition-colors duration-300">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-900 text-lg mb-2">Trusted</h4>
                    <p class="text-gray-600">Parent-approved</p>
                </div>

                <div class="text-center group">
                    <div
                        class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition-colors duration-300">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-900 text-lg mb-2">Easy Booking</h4>
                    <p class="text-gray-600">Just a few taps</p>
                </div>

                <div class="text-center group">
                    <div
                        class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition-colors duration-300">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-900 text-lg mb-2">Family First</h4>
                    <p class="text-gray-600">Made for parents</p>
                </div>
            </div>
        </div>
    </section>


    <section class="relative py-24 lg:py-32 overflow-hidden">
        <!-- Dynamic Gradient Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900">
            <!-- Animated gradient overlay -->
            <div
                class="absolute inset-0 bg-gradient-to-tr from-purple-500/20 via-pink-500/10 to-indigo-500/20 animate-pulse">
            </div>

            <!-- Mesh pattern overlay -->
            <div class="absolute inset-0 opacity-30"
                style="background-image: radial-gradient(circle at 25% 25%, rgba(139, 92, 246, 0.1) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(236, 72, 153, 0.1) 0%, transparent 50%)">
            </div>
        </div>

        <!-- Floating Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute -top-40 -left-40 w-80 h-80 bg-gradient-to-r from-purple-400/20 to-pink-400/20 rounded-full mix-blend-multiply filter blur-xl animate-blob">
            </div>
            <div
                class="absolute -bottom-40 -right-40 w-80 h-80 bg-gradient-to-r from-indigo-400/20 to-purple-400/20 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute top-1/2 left-1/4 w-40 h-40 bg-gradient-to-r from-rose-400/20 to-pink-400/20 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-4000">
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-20 px-4">
                <div
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm font-medium mb-8 shadow-lg">
                    <div
                        class="w-6 h-6 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center">
                        <span class="text-xs">✨</span>
                    </div>
                    <span>Simple & Effective</span>
                </div>

                <h2 class="text-3xl sm:text-6xl lg:text-7xl font-bold text-white mb-8 leading-tight">
                    How <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-pink-400 via-purple-400 to-indigo-400 animate-gradient-x">4Kiddos</span>
                    Works
                </h2>

                <p class="text-1xl text-purple-100 max-w-4xl mx-auto leading-relaxed">
                    Finding fun for your kids has never been this easy. Just three simple steps to unforgettable
                    memories.
                </p>
            </div>

            <!-- Steps Grid with glassmorphism -->
            <div class="px-4 grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- Step 1: Discover -->
                <div class="group relative">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-purple-400/20 to-pink-400/20 rounded-3xl blur group-hover:blur-none transition-all duration-300">
                    </div>
                    <div
                        class="relative bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 shadow-xl">
                        <div
                            class="w-20 h-20 rounded-3xl bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center mb-8 shadow-lg group-hover:scale-110 transition-transform duration-300 mx-auto">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-white mb-4 text-center">Discover Events</h3>
                        <p class="text-purple-100 leading-relaxed text-center">
                            Browse events by age, category, location, or vibe (yes, vibe). Our smart filters make
                            finding the perfect activity effortless.
                        </p>
                    </div>
                </div>

                <!-- Step 2: Easy Booking -->
                <div class="group relative">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-indigo-400/20 to-purple-400/20 rounded-3xl blur group-hover:blur-none transition-all duration-300">
                    </div>
                    <div
                        class="relative bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 shadow-xl">
                        <div
                            class="w-20 h-20 rounded-3xl bg-gradient-to-r from-indigo-500 to-blue-500 flex items-center justify-center mb-8 shadow-lg group-hover:scale-110 transition-transform duration-300 mx-auto">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                </path>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-white mb-4 text-center">Easy Booking</h3>
                        <p class="text-purple-100 leading-relaxed text-center">
                            Register on the spot with our streamlined booking system, there is no jumping through hoops.
                        </p>
                    </div>
                </div>

                <!-- Step 3: Play -->
                <div class="group relative">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-rose-400/20 to-pink-400/20 rounded-3xl blur group-hover:blur-none transition-all duration-300">
                    </div>
                    <div
                        class="relative bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 shadow-xl">
                        <div
                            class="w-20 h-20 rounded-3xl bg-gradient-to-r from-rose-500 to-pink-500 flex items-center justify-center mb-8 shadow-lg group-hover:scale-110 transition-transform duration-300 mx-auto">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-white mb-4 text-center">Play & Enjoy</h3>
                        <p class="text-purple-100 leading-relaxed text-center">
                            Show up, snap pics, make memories. Digital tickets are ready, reminders are set—now it's
                            time for fun!
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quality Assurance Badge -->
            <div class="text-center px-4">
                <div
                    class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 shadow-xl hover:bg-white/20 transition-all duration-300">
                    <div class="flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6 md:text-left">
                        <div class="text-6xl animate-bounce">🏆</div>
                        <div class="text-center md:text-left">
                            <h4 class="text-2xl font-bold text-white mb-2">Curated Excellence</h4>
                            <p class="text-purple-100 text-lg">
                                Every event is carefully verified and curated because your kid's time (and yours!) is
                                precious.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dynamic Connecting Lines -->
            <div class="hidden md:block absolute inset-0 pointer-events-none">
                <svg class="absolute top-1/2 left-1/3 w-1/3 h-4 transform -translate-y-1/2 -translate-x-1/2">
                    <path d="M0,2 Q50,0 100,2" stroke="url(#gradient1)" stroke-width="2" fill="none"
                        opacity="0.6" />
                    <defs>
                        <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#e879f9;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#a855f7;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                </svg>

                <svg class="absolute top-1/2 left-2/3 w-1/3 h-4 transform -translate-y-1/2 -translate-x-1/2">
                    <path d="M0,2 Q50,0 100,2" stroke="url(#gradient2)" stroke-width="2" fill="none"
                        opacity="0.6" />
                    <defs>
                        <linearGradient id="gradient2" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#a855f7;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#ec4899;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </div>

        <!-- Additional CSS for custom animations -->
        <style>
            @keyframes gradient-x {

                0%,
                100% {
                    background-size: 200% 200%;
                    background-position: left center;
                }

                50% {
                    background-size: 200% 200%;
                    background-position: right center;
                }
            }

            @keyframes blob {
                0% {
                    transform: translate(0px, 0px) scale(1);
                }

                33% {
                    transform: translate(30px, -50px) scale(1.1);
                }

                66% {
                    transform: translate(-20px, 20px) scale(0.9);
                }

                100% {
                    transform: translate(0px, 0px) scale(1);
                }
            }

            .animate-gradient-x {
                animation: gradient-x 15s ease infinite;
            }

            .animate-blob {
                animation: blob 7s infinite;
            }

            .animation-delay-2000 {
                animation-delay: 2s;
            }

            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>
    </section>



    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 md:py-12">
        <div class="container mx-auto px-4 py-6 md:py-12 max-w-7xl">
            <!-- Event Search Section -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-12 overflow-hidden relative"
                id="featureEvents">
                <div class="absolute top-0 right-0 w-64 h-64 -mt-10 -mr-10 bg-purple-100 rounded-full opacity-30">
                </div>
                <div class="absolute bottom-0 left-0 w-48 h-48 -mb-10 -ml-10 bg-purple-50 rounded-full opacity-30">
                </div>

                <div class="relative">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-search text-purple-500 mr-3"></i>
                        let’s turn today into an adventure
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Search Input -->
                        <div class="space-y-2">
                            <label for="search" class="block text-sm font-medium text-gray-700">Search
                                Events</label>
                            <div class="relative rounded-lg">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" wire:model.debounce.300ms="search" id="search"
                                    class="pl-10 w-full text-wrap rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-500 shadow-sm text-gray-900 placeholder-gray-400 py-3"
                                    placeholder="Event name, keyword">
                            </div>
                        </div>

                        <!-- Category Dropdown -->
                        <div class="space-y-2">
                            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                            <div class="relative">
                                <select wire:model="category" id="category"
                                    class="w-full rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-50 shadow-sm text-gray-900 appearance-none py-3 px-4">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="space-y-2">
                            <label for="startDate" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <div class="relative rounded-lg">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="far fa-calendar-alt text-gray-400"></i>
                                </div>
                                <input type="date" wire:model="startDate" id="startDate"
                                    class="pl-10 w-full rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent focus:border-purple-50 shadow-sm text-gray-900 py-3">
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="space-y-2">
                            <label for="endDate" class="block text-sm font-medium text-gray-700">End Date</label>
                            <div class="relative rounded-lg">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="far fa-calendar-alt text-gray-400"></i>
                                </div>
                                <input type="date" wire:model="endDate" id="endDate"
                                    class="pl-10 w-full rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent focus:border-purple-50 shadow-sm text-gray-900 py-3">
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex justify-end items-center space-x-4">
                        <button type="button" wire:click="resetFilters"
                            class="flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors duration-200">
                            <i class="fas fa-redo-alt mr-2 text-gray-500"></i>
                            Reset
                        </button>

                        <button type="button" wire:click="applyFilters"
                            class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg shadow transition-colors duration-300">
                            <i class="fas fa-search mr-2"></i>
                            Search Events
                        </button>
                    </div>

                    <!-- Results Counter -->
                    <div class="mt-6 flex items-center text-sm text-gray-500">
                        <i class="fas fa-layer-group text-purple-400 mr-2"></i>
                        <span>Showing <span class="font-medium text-gray-900">{{ $events->count() }}</span>
                            events</span>
                    </div>
                </div>
            </div>

            <!-- Featured Events Section -->
            <div class="mb-12">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900">
                        <span class="inline-block border-b-4 border-purple-500 pb-1">Featured Events</span>
                    </h2>

                    <!-- View Toggle Buttons -->
                    <div class="flex items-center p-1 bg-gray-100 rounded-lg">
                        <button type="button" wire:click="setView('grid')"
                            class="p-2 rounded-md transition-all {{ $view === 'grid' ? 'bg-white shadow-sm text-purple-700' : 'text-gray-500 hover:text-gray-700' }}">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" wire:click="setView('list')"
                            class="p-2 rounded-md transition-all {{ $view === 'list' ? 'bg-white shadow-sm text-purple-700' : 'text-gray-500 hover:text-gray-700' }}">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <!-- Loading Indicator -->
                <div wire:loading class="w-full py-20">
                    <div class="flex flex-col items-center justify-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-purple-500"></div>
                        <span class="mt-4 text-lg text-gray-500">Loading events...</span>
                    </div>
                </div>

                <!-- Events Display -->
                <div wire:loading.remove>
                    <!-- Grid View -->
                    @if ($view === 'grid')
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                            @forelse ($events as $event)
                                <div
                                    class="group bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:translate-y-[-5px] border border-gray-100">
                                    <!-- Event Image -->
                                    <div class="relative h-56 overflow-hidden">
                                        @if ($event->image)
                                            <img src="{{ Storage::url($event->image) }}" alt="{{ $event->title }}"
                                                class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                        @else
                                            <div
                                                class="w-full h-full bg-gradient-to-br from-purple-500 via-purple-400 to-purple-600 flex items-center justify-center">
                                                <i class="fas fa-calendar-alt text-white text-4xl"></i>
                                            </div>
                                        @endif

                                        <!-- Category Badge -->
                                        <div class="absolute top-0 right-0 mt-4 mr-4">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-90 text-purple-800 shadow-sm">
                                                {{ $event->category->name }}
                                            </span>
                                        </div>

                                        <!-- Event Mode Badge -->
                                        @if ($event->event_mode)
                                            <div class="absolute bottom-0 left-0 mb-4 ml-4">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium shadow-sm
                                            {{ $event->event_mode === 'online'
                                                ? 'bg-green-100 text-green-800'
                                                : ($event->event_mode === 'hybrid'
                                                    ? 'bg-blue-100 text-blue-800'
                                                    : 'bg-yellow-100 text-yellow-800') }}">
                                                    @if ($event->event_mode === 'online')
                                                        <i class="fas fa-video mr-1"></i>
                                                    @elseif($event->event_mode === 'hybrid')
                                                        <i class="fas fa-globe mr-1"></i>
                                                    @else
                                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                                    @endif
                                                    {{ ucfirst($event->event_mode) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Event Details -->
                                    <div class="p-6">
                                        <!-- Date -->
                                        <div class="flex items-center text-sm text-gray-500 mb-2">
                                            <i class="far fa-calendar-alt mr-2 text-purple-500"></i>
                                            {{ $event->start_date->format('M d, Y - h:i A') }}
                                        </div>

                                        <!-- Title -->
                                        <h2
                                            class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors line-clamp-2">
                                            {{ $event->title }}
                                        </h2>

                                        <!-- Description -->
                                        <p class="text-gray-600 mb-4 line-clamp-2 text-sm">
                                            {{ Str::limit(strip_tags($event->description), 100) }}
                                        </p>

                                        <!-- Location -->
                                        <div class="flex items-center text-sm text-gray-500 mb-4">
                                            <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                                            {{ $event->venue }}
                                        </div>

                                        <!-- Action Button -->
                                        <a href="{{ route('events.show', $event) }}"
                                            class="w-full inline-block text-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg shadow transition-colors duration-300">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-3 py-16 text-center bg-white rounded-xl shadow-md">
                                    <div
                                        class="bg-gray-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center">
                                        <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
                                    </div>
                                    <h3 class="mt-6 text-xl font-medium text-gray-900">No events found</h3>
                                    <p class="mt-2 text-gray-500 max-w-sm mx-auto">Try changing your search criteria or
                                        check back later for new exciting events.</p>
                                    <button wire:click="resetFilters"
                                        class="mt-6 inline-flex items-center px-5 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 transition-colors duration-200">
                                        <i class="fas fa-redo-alt mr-2"></i>
                                        Reset Filters
                                    </button>
                                </div>
                            @endforelse
                        </div>
                    @else
                        <!-- List View -->
                        <div class="space-y-6">
                            @forelse ($events as $event)
                                <div
                                    class="group bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:border-purple-200 border border-gray-100">
                                    <div class="sm:flex">
                                        <!-- Event Image -->
                                        <div class="sm:w-60 h-48 relative flex-shrink-0">
                                            @if ($event->image)
                                                <img src="{{ Storage::url($event->image) }}"
                                                    alt="{{ $event->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div
                                                    class="w-full h-full bg-gradient-to-br from-purple-500 via-purple-400 to-purple-600 flex items-center justify-center">
                                                    <i class="fas fa-calendar-alt text-white text-4xl"></i>
                                                </div>
                                            @endif

                                            <!-- Category Badge -->
                                            <div class="absolute top-0 left-0 mt-3 ml-3">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-90 text-purple-800 shadow-sm">
                                                    {{ $event->category->name }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Event Details -->
                                        <div class="p-6 flex-1">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <!-- Title -->
                                                    <h2
                                                        class="text-xl font-bold text-gray-900 group-hover:text-purple-600 transition-colors">
                                                        {{ $event->title }}
                                                    </h2>

                                                    <!-- Date -->
                                                    <div class="flex items-center text-sm text-gray-500 mt-1">
                                                        <i class="far fa-calendar-alt mr-2 text-purple-500"></i>
                                                        {{ $event->start_date->format('M d, Y - h:i A') }}
                                                    </div>
                                                </div>

                                                <!-- Event Mode Badge -->
                                                @if ($event->event_mode)
                                                    <span
                                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium shadow-sm
                                                {{ $event->event_mode === 'online'
                                                    ? 'bg-green-100 text-green-800'
                                                    : ($event->event_mode === 'hybrid'
                                                        ? 'bg-blue-100 text-blue-800'
                                                        : 'bg-yellow-100 text-yellow-800') }}">
                                                        @if ($event->event_mode === 'online')
                                                            <i class="fas fa-video mr-1"></i>
                                                        @elseif($event->event_mode === 'hybrid')
                                                            <i class="fas fa-globe mr-1"></i>
                                                        @else
                                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                                        @endif
                                                        {{ ucfirst($event->event_mode) }}
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Description -->
                                            <p class="text-gray-600 mt-3 mb-4 line-clamp-2">
                                                {{ Str::limit(strip_tags($event->description), 150) }}
                                            </p>

                                            <!-- Location -->
                                            <div class="flex items-center text-sm text-gray-500 mb-4">
                                                <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                                                {{ $event->venue }}
                                            </div>

                                            <!-- Action Button -->
                                            <div class="flex justify-end">
                                                <a href="{{ route('events.show', $event) }}"
                                                    class="px-5 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition duration-200 shadow-sm font-medium">
                                                    View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-16 text-center bg-white rounded-xl shadow-md">
                                    <div
                                        class="bg-gray-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center">
                                        <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
                                    </div>
                                    <h3 class="mt-6 text-xl font-medium text-gray-900">No events found</h3>
                                    <p class="mt-2 text-gray-500 max-w-sm mx-auto">Try changing your search criteria or
                                        check back later for new exciting events.</p>
                                    <button wire:click="resetFilters"
                                        class="mt-6 inline-flex items-center px-5 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 transition-colors duration-200">
                                        <i class="fas fa-redo-alt mr-2"></i>
                                        Reset Filters
                                    </button>
                                </div>
                            @endforelse
                        </div>
                    @endif
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $events->links() }}
                </div>
            </div>
        </div>

    </section>

    <section class="px-4 sm:px-6 lg:px-8 py-16 lg:py-24 bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900">
      <div class="px-4 max-w-4xl mx-auto text-center">
          <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
              Join the 4kiddos Family
          </h2>
          <p class="text-xl text-purple-100 mb-8">
              Thousands of families are already finding their next adventure on 4kiddos.
          </p>
          <p class="text-lg text-purple-100 mb-8">
              Log in, explore your city, and let the memories begin.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
              <a href="{{ route('register.now') }}"
                  class="bg-white text-purple-600 px-4 py-2 rounded-lg text-lg font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                  Create Your Free Account
              </a>
              <a href="{{ route('register.now') }}"
                  class="border-2 border-white text-white px-4 py-2 rounded-lg text-lg font-semibold hover:bg-white hover:text-purple-600 transition-all duration-300">
                  List an Event
              </a>
          </div>
      </div>
  </section>


    <section class="mt-12 bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-8 md:px-12 lg:px-16 w-full">
        {{-- Main Categories Section --}}
        <div class="mb-16 relative max-w-7xl mx-auto">
            <div
                class="flex flex-col md:flex-row justify-center md:justify-between items-center mb-8 border-b border-gray-200 pb-6">
                <div class="text-center md:text-left">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-2">Main Categories</h2>
                    <p class="text-gray-600 text-lg">Explore our most popular categories</p>
                </div>
                <div class="flex justify-center md:justify-start gap-3 mt-4 md:mt-0">


                    <a href="{{ route('category') }}"
                        class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg shadow transition-colors duration-300">
                        Category Listing
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Featured Category Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                @foreach ($categories as $category)
                    <div
                        class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 h-72">
                        @if ($category->image)
                            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-br from-purple-500 via-purple-400 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-white text-4xl"></i>
                            </div>
                        @endif
                        {{-- <img src="{{ asset('images/' . $category['image']) }}" alt="{{ $category['name'] }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"> --}}
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-90">
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-white text-2xl font-bold mb-2 text-center">{{ $category->name }}</h3>
                            <div
                                class="flex items-center transform translate-y-8 opacity-0 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                                <a href="{{ route('category') }}"
                                    class="text-white flex items-center text-sm font-medium mt-2 hover:underline">
                                    Explore
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Explore Categories Section --}}
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <span class="bg-purple-100 text-purple-700 px-4 py-1.5 rounded-full text-sm font-medium">Discover
                    More</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-4 mb-2">Explore Vibrant Categories</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Discover events that spark your curiosity and
                    passion</p>
            </div>

            {{-- Category Pills with Improved Layout --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
                @foreach (['Charity & Causes', 'Hobbies & Interests', 'Educational Events', 'Seasonal & Holiday', 'STEM & Coding', 'Homeschool-Friendly', 'Tutoring & Test Prep', 'Special Needs & Inclusive'] as $category)
                    <div
                        class="bg-white rounded-lg p-4 flex justify-between items-center shadow-sm hover:shadow-md hover:bg-gray-50 transition-all duration-300 border border-gray-100">
                        <span class="font-medium text-gray-800">{{ $category }}</span>
                        <div
                            class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center group-hover:bg-purple-200 transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- View All Categories Button --}}
            <div class="mt-12 text-center">
                <a href="{{ route('category') }}"
                    class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg shadow transition-colors duration-300">
                    View All Categories
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>


    <section class="bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900 py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="text-center mb-10 md:mb-20">
              <div
                  class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm font-medium mb-8 shadow-lg">
                  <div
                      class="w-6 h-6 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center">
                      <span class="text-xs">✨</span>
                  </div>
                  <span>Voices That Matter</span>
              </div>

              <h2 class="text-3xl sm:text-6xl lg:text-7xl font-bold text-white mb-8 leading-tight">
                  What <span
                      class="text-transparent bg-clip-text bg-gradient-to-r from-pink-400 via-purple-400 to-indigo-400 animate-gradient-x">Our Families</span>
                  Are Saying
              </h2>

              <p class="text-1xl px-4 text-purple-100 max-w-4xl mx-auto leading-relaxed">
                See what parents and organizers are saying about our events
              </p>
          </div>

            <!-- Testimonial Cards -->
            <div class="px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div
                    class="bg-white/10 backdrop-blur-md rounded-3xl p-2 border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 shadow-xl">
                    <div class="p-8">
                        <div class="flex items-center mb-6">
                            <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center mr-4">
                                {{-- <svg class="w-6 h-6 text-purple-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg> --}}
                                <img src="{{ asset('testimonials/parent-3.jpg') }}" alt="User" class="w-12 h-12 rounded-full object-cover">

                            </div>
                            <div>
                                <h4 class="font-semibold text-white text-lg">Jessica T.</h4>
                                <p class="text-white">mom of 3</p>
                            </div>
                        </div>

                        <div class="flex mb-8">
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        </div>

                        <div class="relative">
                            <svg class="absolute -top-5 -left-2 h-6 w-6 text-purple-100 transform -rotate-12"
                                fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
                                <path
                                    d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
                            </svg>
                            <p class="relative text-white italic font-medium text-lg">
                                "Every time I open 4kiddos, I find something new. It's like a treasure map for parents.
                                I even found a glow-in-the-dark painting class down the street!"
                            </p>
                        </div>


                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div
                    class="bg-white/10 backdrop-blur-md rounded-3xl p-2 border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 shadow-xl">
                    <div class="p-8">
                        <div class="flex items-center mb-6">
                            <div class="h-12 w-12 rounded-full bg-pink-100 flex items-center justify-center mr-4">
                                {{-- <svg class="w-6 h-6 text-pink-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg> --}}
                                <img src="{{ asset('testimonials/parent-2.jpg') }}" alt="User" class="w-12 h-12 rounded-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-semibold text-white text-lg">Brandon & Mariah</h4>
                                <p class="text-white">proud parents of Ava (2)</p>
                            </div>
                        </div>

                        <div class="flex mb-8">
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        </div>

                        <div class="relative">
                            <svg class="absolute -top-5 -left-2 h-6 w-6 text-pink-100 transform -rotate-12"
                                fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
                                <path
                                    d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
                            </svg>
                            <p class="relative text-white italic font-medium text-lg">
                                "We were new in town and didn't know where to go with our toddler. 4kiddos made it feel
                                like we belonged instantly."
                            </p>
                        </div>


                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div
                    class="bg-white/10 backdrop-blur-md rounded-3xl p-2 border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 shadow-xl">
                    <div class="p-8">
                        <div class="flex items-center mb-6">
                            <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                                {{-- <svg class="w-6 h-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg> --}}
                                <img src="{{ asset('testimonials/parent-1.jpg') }}" alt="User" class="w-12 h-12 rounded-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-semibold text-white text-lg">James F.</h4>
                                <p class="text-white">Solo Father & science lover</p>
                            </div>
                        </div>

                        <div class="flex mb-8">
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                        </div>

                        <div class="relative">
                            <svg class="absolute -top-5 -left-2 h-6 w-6 text-blue-100 transform -rotate-12"
                                fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
                                <path
                                    d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
                            </svg>
                            <p class="relative text-white italic font-medium text-lg">
                                "Booked a STEM camp, a nature walk, and a puppet show... all before breakfast. 4kiddos
                                is my parenting superpower."
                            </p>
                        </div>


                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="mt-10 md:mt-20 px-4">
                <div
                    class="max-w-5xl mx-auto bg-white/10 backdrop-blur-md rounded-3xl p-4 border border-white/20 hover:bg-white/20 hover:border-white/30 transition-all duration-300 shadow-xl">
                    <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-white/10">
                        <!-- Stat 1 -->
                        <div class="p-2 text-center">
                            <div
                                class="inline-flex items-center justify-center h-14 w-14 rounded-full bg-white/20 mb-4">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                </svg>
                            </div>
                            <p class="text-2xl md:text-5xl font-bold text-white">98%</p>
                            <p class="mt-2 text-white/80 text-sm font-medium uppercase tracking-wider">Parent
                                Satisfaction</p>
                        </div>

                        <!-- Stat 2 -->
                        <!-- Stat 2 -->
                        <div class="p-2 text-center">
                            <div
                                class="inline-flex items-center justify-center h-14 w-14 rounded-full bg-white/20 mb-4">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h11M9 21V3m0 0l-4 4m4-4l4 4" />
                                </svg>
                            </div>
                            <p class="text-2xl md:text-5xl font-bold text-white">12K+</p>
                            <p class="mt-2 text-white/80 text-sm font-medium uppercase tracking-wider">Families Engaged
                            </p>
                        </div>

                        <!-- Stat 3 -->
                        <div class="p-2 text-center" style="border: unset;">
                            <div
                                class="inline-flex items-center justify-center h-14 w-14 rounded-full bg-white/20 mb-4">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.75 17L12 21l2.25-4M12 3v18" />
                                </svg>
                            </div>
                            <p class="text-2xl md:text-5xl font-bold text-white">500+</p>
                            <p class="mt-2 text-white/80 text-sm font-medium uppercase tracking-wider">Events Hosted
                            </p>
                        </div>

                        <!-- Stat 4 -->
                        <div class="p-2 text-center">
                            <div
                                class="inline-flex items-center justify-center h-14 w-14 rounded-full bg-white/20 mb-4">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="text-2xl md:text-5xl font-bold text-white">4.9/5</p>
                            <p class="mt-2 text-white/80 text-sm font-medium uppercase tracking-wider">Average Rating
                            </p>
                        </div>
                    </div>
                </div>
            </div>
    </section>

</div>
