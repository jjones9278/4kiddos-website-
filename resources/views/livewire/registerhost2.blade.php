<div>
    <div class="flex justify-center h-screen">
        <!-- Left side form -->
        <div class="w-full md:w-1/2 flex flex-col justify-center p-8 md:p-16 overflow-y-auto">
            <div class="max-w-md mx-auto">
                <!-- Logo -->
                <div class="flex justify-center mb-8">
                    <div class="text-center">
                        <img src="{{ asset('images/4Kiddos-logo.webp') }}" alt="4kiddos Logo" class="h-12 mx-auto">
                        <h1 class="mt-6 text-3xl font-bold text-gray-900">Welcome to 4kiddos 👋</h1>
                        <p class="mt-2 text-sm text-gray-600">Create an account or <a href="{{ url('/admin/login') }}"
                                class="text-purple-600 hover:text-purple-800 font-medium">Log
                                in</a> to get started</p>
                    </div>
                </div>
                <!-- Registration Form -->
                <form wire:submit.prevent="submit" class="space-y-6">
                    <!-- Name Fields -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">First
                                Name <span class="text-red-500">*</span></label>
                            <input placeholder="First Name" type="text" id="name" wire:model="name"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                                required>
                            @error('name')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="lastName" class="block text-sm font-medium text-gray-700">Last Name <span
                                    class="text-red-500">*</span></label>
                            <input placeholder="Last Name" type="text" id="lastName" wire:model="lastName"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300
rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                                required>
                            @error('lastName')
                                <span class="text-red-500 text-xs">{{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email
                            <span class="text-red-500">*</span></label>
                        <input placeholder="your-email@example.com" type="email" id="email" wire:model="email"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-
md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                            required>
                        @error('email')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- City & State Fields -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700">City <span
                                    class="text-red-500">*</span></label>
                            <input placeholder="City" type="text" id="city" wire:model="city"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                                required>
                            @error('city')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700">State <span
                                    class="text-red-500">*</span></label>
                            <input placeholder="State" type="text" id="state" wire:model="state"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                                required>
                            @error('state')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Password Fields -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <input placeholder="Password" type="password" id="password" wire:model="password"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300
rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                                    required>
                                <button type="button" onclick="togglePasswordVisibility('password')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0
0 20 20"
                                        fill="currentColor">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10
3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0
11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <span class="text-red-500 text-xs">{{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium
text-gray-700">Confirm
                                Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input placeholder="Confirm Password" type="password" id="password_confirmation"
                                    wire:model="password_confirmation"
                                    class="mt-1 block w-full
px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-
purple-500 focus:border-purple-500"
                                    required>
                                <button type="button" onclick="togglePasswordVisibility('password_confirmation')"
                                    class="absolute inset-y-0
right-0 pr-3 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0
0 20 20"
                                        fill="currentColor">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10
3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0
11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Child's Age(s) Field -->
                    <div>
                        <label for="child_ages" class="block text-sm font-medium text-gray-700">Child's Age(s)</label>
                        <input placeholder="e.g., 3, 7, 12" type="text" id="child_ages" wire:model="child_ages"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300
rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                        @error('child_ages')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Event Interests -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Event Interests</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="event_interests" value="outdoor_fun"
                                    class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">Outdoor Fun</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="event_interests" value="stem_activities"
                                    class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">STEM Activities</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="event_interests" value="arts_crafts"
                                    class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">Arts & Crafts</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="event_interests" value="sports_movement"
                                    class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">Sports & Movement</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="event_interests" value="parent_me"
                                    class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">Parent & Me</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="event_interests" value="seasonal_events"
                                    class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">Seasonal Events</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="event_interests" value="free_events"
                                    class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">Free Events</span>
                            </label>
                        </div>
                        @error('event_interests')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- How did you hear about us? -->
                    <div>
                        <label for="referral_source" class="block text-sm font-medium text-gray-700">How did you hear
                            about us?</label>
                        <select id="referral_source" wire:model="referral_source"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select an option</option>
                            <option value="social_media">Social Media</option>
                            <option value="search_engine">Search Engine</option>
                            <option value="friend_family">Friend/Family</option>
                            <option value="local_event">Local Event</option>
                            <option value="other">Other</option>
                        </select>
                        @error('referral_source')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Affiliate Interest -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" wire:model="affiliate_interest"
                                class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">I'm interested in becoming a 4kiddos affiliate or
                                earning rewards</span>
                        </label>
                        @error('affiliate_interest')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Register Button -->
                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border
border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-
r from-purple-600 to-pink-500 hover:from-purple-700 hover:to-pink-600 focus:outline-
none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-150">
                            <span wire:loading.remove wire:target="submit">Register</span>
                            <span wire:loading wire:target="submit" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-
8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3
7.938l3-2.647z"></path>
                                </svg>
                                Processing...
                            </span>
                        </button>
                    </div>
                    <!-- Terms and Privacy Links -->
                    <div class="text-center text-xs text-gray-600">
                        <p>By registering, you agree to our <a href="#"
                                class="text-purple-600
hover:text-purple-800">Terms of Service</a> and <a
                                href="#" class="text-purple-600
hover:text-purple-800">Privacy Policy</a>.</p>
                    </div>
                    <!-- Already Registered Link -->
                    <div class="text-center">
                        <p class="text-sm text-gray-600">Already have an account? <a href="{{ url('/admin/login') }}"
                                class="font-medium text-purple-600 hover:text-purple-800">Log
                                in</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</div>

<div>
    <div class="flex justify-center h-screen">
        <!-- Left side form -->
        <div class="w-full md:w-1/2 flex flex-col justify-center p-8 md:p-16 overflow-y-auto">
            <div class="max-w-md mx-auto">
                <!-- Logo -->
                <div class="flex justify-center mb-8">
                    <div class="text-center">
                        <img src="{{ asset('images/4Kiddos-logo.webp') }}" alt="4kiddos Logo" class="h-12 mx-auto">
                        {{-- <h1 class="font-bold text-4xl">4kiddos</h1> --}}
                        <h1 class="mt-6 text-3xl font-bold text-gray-900">Welcome to 4kiddos 👋</h1>
                        <p class="mt-2 text-sm text-gray-600">Create an account or <a href="{{ url('/admin/login') }}" class="text-purple-600 hover:text-purple-800 font-medium">Log in</a> to get started</p>
                    </div>
                </div>

                <!-- Registration Form -->
                <form wire:submit.prevent="submit" class="space-y-6">
                    <!-- Name Fields -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                            <input placeholder="First Name" type="text" id="name" wire:model="name" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="lastName" class="block text-sm font-medium text-gray-700">Last Name</label>
                            <input placeholder="Last Name" type="text" id="lastName" wire:model="lastName" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                            @error('lastName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                        <input placeholder="your-email@example.com" type="email" id="email" wire:model="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password Fields -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input placeholder="Password" type="password" id="password" wire:model="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                                <button type="button" onclick="togglePasswordVisibility('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input placeholder="Confirm Password" type="password" id="password_confirmation" wire:model="password_confirmation" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                                <button type="button" onclick="togglePasswordVisibility('password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            @error('password_confirmation') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Register Button -->
                    <div>
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-purple-600 to-pink-500 hover:from-purple-700 hover:to-pink-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-150">
                            <span wire:loading.remove wire:target="submit">Register</span>
                            <span wire:loading wire:target="submit" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Processing...
                            </span>
                        </button>
                    </div>

                    <!-- Terms and Privacy Links -->
                    <div class="text-center text-xs text-gray-600">
                        <p>By registering, you agree to our <a href="#" class="text-purple-600 hover:text-purple-800">Terms of Service</a> and <a href="#" class="text-purple-600 hover:text-purple-800">Privacy Policy</a>.</p>
                    </div>

                    <!-- Already Registered Link -->
                    <div class="text-center">
                        <p class="text-sm text-gray-600">Already have an account? <a href="{{ url('/admin/login') }}" class="font-medium text-purple-600 hover:text-purple-800">Log in</a></p>
                    </div>
                </form>

                <!-- Language Selector and Branding -->
                {{-- <div class="mt-8 text-center">
                    <p class="text-sm text-gray-500">Event Ticketing by 4kiddos 📍</p>
                    <div class="inline-block mt-2">
                        <button class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 bg-white hover:bg-gray-50">
                            <span class="mr-2">🌐</span>
                            English
                            <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div> --}}
            </div>
        </div>

        <!-- Right side image with features -->
        {{-- <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-purple-600 to-pink-500">
            <div class="flex flex-col justify-center items-center p-12 text-white w-full">
                <h2 class="text-3xl font-bold mb-12">Create unforgettable events</h2>
                
                <!-- Feature items -->
                <div class="space-y-12 w-full max-w-md">
                    <!-- Feature 1 -->
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 bg-white bg-opacity-20 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold">Setup in Minutes</h3>
                            <p class="mt-1 text-white text-opacity-80">Create and customize your event page instantly</p>
                        </div>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 bg-white bg-opacity-20 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold">No Credit Card Required</h3>
                            <p class="mt-1 text-white text-opacity-80">Get started for free, no subscription fees</p>
                        </div>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 bg-white bg-opacity-20 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold">Sell More Than Tickets</h3>
                            <p class="mt-1 text-white text-opacity-80">Products, merchandise, and flexible pricing options</p>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>

    <script>
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</div>