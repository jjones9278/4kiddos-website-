        <!-- Centered Card Container -->
        <div class="w-full max-w-5xl bg-white rounded-lg shadow-lg overflow-hidden flex flex-col md:flex-row">
            <!-- Left panel: Login form -->
            <div class="w-full flex flex-col p-8">
                <!-- Logo -->
                <div class="flex justify-center mb-6">
                    <img src="{{ $logo }}" alt="{{ config('app.name') }}" class="h-10">
                </div>

                <!-- Welcome text -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">Welcome back <span class="text-yellow-500">👋</span></h1>
                    <p class="text-gray-600 mt-1">Don't have an account? <a href="{{ route('register.now') }}" class="text-primary-600 hover:text-primary-500">Sign up</a></p>
                </div>

                <!-- Login form -->
                {{-- {{ $this->form }} --}}

                

                <!-- Footer -->
                <div class="mt-6 text-center text-sm text-gray-600">
                    <p>Event Management by  <span class="text-primary-600">4Kiddos</span></p>
                    
                    <div class="mt-4">
                        <button type="button" class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-sm leading-5 font-medium text-gray-700 bg-white hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:text-gray-800 active:bg-gray-50 transition ease-in-out duration-150">
                            <svg class="w-5 h-5 mr-1 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                            </svg>
                            English
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right panel: Features -->
            {{-- <div class="w-full md:w-1/2 bg-primary-600">
                <div class="h-full flex flex-col justify-center p-8">
                    @foreach ($features as $feature)
                        <div class="mb-10 last:mb-0">
                            <div class="bg-white/10 p-2 w-10 h-10 rounded-full flex items-center justify-center mb-3">
                                <x-dynamic-component :component="$feature['icon']" class="w-5 h-5 text-white" />
                            </div>
                            <h3 class="text-lg font-semibold text-white mb-2">{{ $feature['title'] }}</h3>
                            <p class="text-white/80 text-sm">{{ $feature['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div> --}}
        </div>

