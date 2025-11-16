<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/fav-4kiddos-logo.png') }}">
    <title>@yield('title', '4kiddos - Professional Event Management')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet">
    <script src="https://js.stripe.com/v3/"></script>
    <!-- MailerLite Universal -->
{{-- <script>
    (function(w,d,e,u,f,l,n){w[f]=w[f]||function(){(w[f].q=w[f].q||[])
    .push(arguments);},l=d.createElement(e),l.async=1,l.src=u,
    n=d.getElementsByTagName(e)[0],n.parentNode.insertBefore(l,n);})
    (window,document,'script','https://assets.mailerlite.com/js/universal.js','ml');
    ml('account', '715197');
</script> --}}
<!-- End MailerLite Universal -->
    
   
    <style>
        html {
            scroll-behavior: smooth;
        }

        /* .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        } */

        /*.fi-sidebar {
    background-color: #fafafa;
}*/     .gradient-bg {
    background: linear-gradient(135deg, #c4b5fd 0%, #f9a8d4 100%);
        }
        
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.4;
            z-index: 0;
        }

        body {
            /* font-family: "Inter", sans-serif; */
            /* font-family: 'Poppins', sans-serif; */
            font-family: "Varela Round", sans-serif;
        }

        body {
            /* background-color: #0c1023; */
        }
        .gradient-text {
            background: linear-gradient(to right, #c084fc, #e879f9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        #hero-section{
            background: url('images/children-playing.jpg');
            height: 80vh;
            text-align: center;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-color: #020202;
            border-radius: 8px;
        }

        .prose {
            max-width: none;
        }
        .prose h1, .prose h2, .prose h3, .prose h4 {
            color: #1f2937;
            font-weight: 700;
        }
        .prose h1 { font-size: 2.25rem; line-height: 2.5rem; }
        .prose h2 { font-size: 1.875rem; line-height: 2.25rem; }
        .prose h3 { font-size: 1.5rem; line-height: 2rem; }
        .prose p { margin-bottom: 1.5rem; line-height: 1.75; }
        .prose blockquote {
            border-left: 4px solid #8b5cf6;
            padding-left: 1.5rem;
            font-style: italic;
            color: #6b7280;
        }
        .prose ul, .prose ol {
            margin-bottom: 1.5rem;
            padding-left: 2rem;
        }
        .prose li {
            margin-bottom: 0.5rem;
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },

                        'brand-purple': {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        },
                        'brand-pink': {
                            50: '#fdf2f8',
                            100: '#fce7f3',
                            200: '#fbcfe8',
                            300: '#f9a8d4',
                            400: '#f472b6',
                            500: '#ec4899',
                            600: '#db2777',
                            700: '#be185d',
                            800: '#9d174d',
                            900: '#831843',
                        },

                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-in-out',
                        'slide-up': 'slideUp 0.8s ease-out',
                        // 'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(40px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        // float: {
                        //     '0%, 100%': { transform: 'translateY(0)' },
                        //     '50%': { transform: 'translateY(-10px)' },
                        // }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex-shrink-0 flex items-center">
                        
                        <img 
                            src="{{ asset('images/4Kiddos-logo.webp') }}" 
                            alt="4kiddos-logo" 
                            class="h-10 sm:h-12 object-contain"
                            />

                    </a>
                </div>
                <div class="hidden md:flex md:items-center md:space-x-4">
                    {{-- <a href="/" class="px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                        Home
                    </a> --}}
                     <a href="{{ route('sales.contact')}}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                        Contact Sales
                    </a>
                     <a href="{{ route('faq')}}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                        Help Center
                    </a>
                    <a href="{{ route('resources') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                        Resources
                    </a>
                     <a href="{{ route('blog.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                        Blog
                    </a>
                    @if(auth()->check())
                    <!-- <a href="/tickets" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-purple-600 transition duration-150">
                        My Tickets
                    </a> -->
                    <a href="/admin" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-purple-600 transition duration-150">
                        Dashboard
                    </a>
                    @else
                    <a href="/admin/login" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-purple-600 transition duration-150">
                        Login
                    </a>
                    <a href="{{ route("register.now")}}" class="px-4 py-2 rounded-md text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 transition duration-150 shadow-sm">
                        Register
                    </a>
                    @endif
                </div>
                <div class="flex items-center">
                    <div class="ml-3 relative">
                        @if(auth()->check())
                        <div class="group relative">
                            <button class="flex items-center text-sm focus:outline-none">
                                @php
                                    $avatarUrl = Auth::user()->getFilamentAvatarUrl();
                                @endphp
                                @if($avatarUrl && filter_var($avatarUrl, FILTER_VALIDATE_URL))
                                    <img src="{{ $avatarUrl }}" alt="Profile" class="h-8 w-8 rounded-full object-cover border border-purple-200" />
                                @else
                                    <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-semibold">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                                <span class="ml-2 text-gray-700">{{ Auth::user()->name }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="hidden group-hover:block absolute right-0 mt-0 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="/admin/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                                <!-- <a href="/settings" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a> -->
                                <form method="POST" action="/admin/logout">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</button>
                                </form>
                            </div>
                        </div>
                        @else
                        <div class="flex items-center md:hidden">
                            <a href="/admin/login" class="text-gray-600 hover:text-purple-600 mr-4">
                                Login
                            </a>
                            <a href="{{ route('register.now')}}" class="px-3 py-1 rounded-md text-sm font-medium text-white bg-purple-600 hover:bg-purple-700">
                                Register
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Mobile menu, show/hide based on menu state -->
            <div id="mobile-menu" class="hidden md:hidden">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                     @if(auth()->check())
                        <a href="/" class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:bg-gray-50">
                            Events
                        </a>
                        <a href="/tickets" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-50">
                            My Tickets
                        </a>
                        <a href="/admin" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-50">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('sales.contact')}}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                            Contact Sales
                        </a>
                        <a href="{{ route('faq')}}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                            Help Center
                        </a>
                        <a href="{{ route('resources') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                            Resources
                        </a>
                        
                        <a href="{{ route('blog.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-purple-600 transition duration-150">
                            Blog
                        </a>
                        
                    @endif

                </div>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main class="flex-grow">
        <!-- <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"> -->
            @yield('content')
        <!-- </div> -->
    </main>


    <!-- Footer -->
    
    <footer class="pt-12 bg-gradient-to-br from-slate-800 to-slate-900 border-t border-slate-700 shadow-sm">
        <div class="max-w-7xl mx-auto px-8 sm:px-6 py-12 sm:py-16 lg:px-8">
            <!-- Main footer content -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-5 gap-12">
                <!-- Brand section -->
                <div class="lg:col-span-2">
                    <div class="flex items-center mb-6">
                        {{-- <div class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div> --}}
                        <img 
                            src="{{ asset('images/4Kiddos-logo.webp') }}" 
                            alt="4kiddos-logo" 
                            class="h-10 sm:h-12 object-contain"
                            />
                        {{-- <span class="ml-3 text-2xl font-bold text-white">4kiddos</span> --}}
                    </div>
                    <p class="text-gray-300 text-base leading-relaxed mb-8 pr-4">
                        The premier platform for discovering, creating, and managing events that matter to you. Connect with your community through memorable experiences.
                    </p>
                    
                    <!-- App download section -->
                    {{-- <div class="space-y-4">
                        <h4 class="font-semibold text-gray-300 text-sm">Get the app</h4>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="#" class="inline-block transition-transform hover:scale-105">
                                <img src="/api/placeholder/140/48" alt="Download on App Store" class="h-12 w-auto">
                            </a>
                            <a href="#" class="inline-block transition-transform hover:scale-105">
                                <img src="/api/placeholder/140/48" alt="Get it on Google Play" class="h-12 w-auto">
                            </a>
                        </div>
                    </div> --}}
                </div>
                
                <!-- Company and Support sections (Mobile) -->
                <div class="block sm:hidden">
                    <div class="grid grid-cols-2 gap-8">
                        <!-- Company section -->
                        <div class="text-center">
                            <h3 class="font-semibold text-gray-100 text-sm uppercase tracking-wider mb-6">Company</h3>
                            <ul class="space-y-4">
                                <li><a href="{{ route('resources') }}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Resources</a></li>
                                <li><a href="{{ route('filament.admin.auth.login') }}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Login</a></li>
                                <li><a href="{{ route('register.now') }}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Register</a></li>
                            </ul>
                        </div>
                        
                        <!-- Support section -->
                        <div class="text-center">
                            <h3 class="font-semibold text-gray-100 text-sm uppercase tracking-wider mb-6">Support</h3>
                            <ul class="space-y-4">
                                <li><a href="{{ route('faq')}}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Help Center</a></li>
                                <li><a href="{{ route('sales.contact')}}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Contact Us</a></li>
                                <li><a href="{{ route('faq')}}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">FAQs</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Company section (Desktop) -->
                <div class="hidden sm:block">
                    <h3 class="font-semibold text-gray-100 text-sm uppercase tracking-wider mb-6">Company</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('resources') }}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Resources</a></li>
                        <li><a href="{{ route('filament.admin.auth.login') }}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Login</a></li>
                        <li><a href="{{ route('register.now') }}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Register</a></li>
                    </ul>
                </div>
                
                <!-- Support section (Desktop) -->
                <div class="hidden sm:block">
                    <h3 class="font-semibold text-gray-100 text-sm uppercase tracking-wider mb-6">Support</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('faq')}}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Help Center</a></li>
                        <li><a href="{{ route('sales.contact')}}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">Contact Us</a></li>
                        <li><a href="{{ route('faq')}}" class="text-gray-300 hover:text-purple-400 transition-colors duration-200 text-sm">FAQs</a></li>
                    </ul>
                </div>
                
                <!-- Connect section -->
                <div class="text-center sm:text-left">
                    <h3 class="font-semibold text-gray-100 text-sm uppercase tracking-wider mb-6">Connect</h3>
                    <div class="flex justify-center sm:justify-start space-x-4 mb-6">
                        <a href="https://www.facebook.com/share/1971gVPdVV/" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                            <span class="sr-only">Facebook</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/only4kiddos?igsh=MWV0ZjViaWwxcHBsbA==" class="text-gray-400 hover:text-pink-600 transition-colors duration-200">
                            <span class="sr-only">Instagram</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="https://www.pinterest.com/only4kiddos/" class=" text-gray-400 hover:text-red-600 transition-colors duration-200">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2C6.477 2 2 6.477 2 12c0 4.284 2.721 7.94 6.51 9.343-.09-.794-.17-2.012.035-2.881.186-.802 1.195-5.111 1.195-5.111s-.304-.61-.304-1.511c0-1.414.82-2.47 1.84-2.47.868 0 1.287.652 1.287 1.434 0 .874-.556 2.18-.843 3.392-.24 1.015.509 1.841 1.507 1.841 1.81 0 3.2-1.908 3.2-4.658 0-2.439-1.754-4.147-4.26-4.147-2.905 0-4.611 2.176-4.611 4.428 0 .875.336 1.815.755 2.324a.304.304 0 01.07.29c-.077.319-.247 1.015-.28 1.157-.043.184-.14.224-.323.136-1.203-.563-1.955-2.33-1.955-3.751 0-3.05 2.218-5.857 6.4-5.857 3.356 0 5.96 2.393 5.96 5.588 0 3.327-2.097 6.01-5.005 6.01-1.008 0-1.958-.524-2.28-1.14l-.619 2.354c-.223.85-.828 1.915-1.234 2.566A10.001 10.001 0 1012 2z"/>
                            </svg>
                        </a>
                    </div>

                    
                    
                    <!-- Newsletter signup -->
                    <div class="mt-8">
                        <h4 class="font-semibold text-gray-100 text-sm mb-4">Join the 4kiddos family</h4>
                        <form class="w-full" data-newsletter-form data-source="website">
                            @csrf
                            {{-- <input 
                                type="name" 
                                placeholder="Enter your name" 
                                class="w-full sm:w-auto md:w-full px-4 py-2 mb-2 text-sm border border-gray-600 rounded-md bg-gray-700 text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent"
                            > --}}
                            <input 
                                type="email" 
                                placeholder="Enter your email" 
                                class="w-full sm:w-auto md:w-full px-4 py-2 mb-2 text-sm border border-gray-600 rounded-md bg-gray-700 text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent"
                            >
                            <button 
                                type="submit" 
                                class="w-full sm:w-auto md:w-full px-6 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:ring-offset-2 focus:ring-offset-gray-900 transition-colors duration-200"
                            >
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </div>


            
            <!-- Bottom section -->
            <div class="pt-8 mt-12 border-t border-gray-600">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-sm text-gray-300 mb-4 md:mb-0">
                        &copy; {{ date('Y') }} 4kiddos. All rights reserved.
                    </div>
                    <div class="flex flex-wrap justify-center md:justify-end gap-x-6 gap-y-2">
                        <a href="{{route('terms')}}" class="text-sm text-gray-300 hover:text-purple-600 transition-colors duration-200">Terms of Service</a>
                        <a href="{{route('privacy.policy')}}" class="text-sm text-gray-300 hover:text-purple-600 transition-colors duration-200">Privacy Policy</a>
                        {{-- <a href="#" class="text-sm text-gray-300 hover:text-purple-600 transition-colors duration-200">Cookie Policy</a>
                        <a href="#" class="text-sm text-gray-300 hover:text-purple-600 transition-colors duration-200">Security</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript for mobile menu toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            menuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        });
    </script>
    <script>
        // newsletter-signup.js
        class NewsletterSignup {
            constructor(formSelector = '[data-newsletter-form]') {
                // console.log("dddd");
                
                this.form = document.querySelector(formSelector);
                this.emailInput = this.form?.querySelector('input[type="email"]');
                this.submitButton = this.form?.querySelector('button[type="submit"]');
                this.messageContainer = this.form?.querySelector('[data-message]');
                
                if (this.form) {
                    this.init();
                }
            }

            init() {
                this.form.addEventListener('submit', this.handleSubmit.bind(this));
                this.emailInput.addEventListener('input', this.clearMessages.bind(this));
            }

            async handleSubmit(e) {
                e.preventDefault();
                
                const email = this.emailInput.value.trim();
                console.log(email);
                if (!this.validateEmail(email)) {
                    this.showMessage('Please enter a valid email address.', 'error');
                    return;
                }

                this.setLoading(true);
                
                try {
                    const response = await fetch('/newsletter/subscribe', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email,
                            // source: 'website'
                        })
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        this.showMessage(data.message, 'success');
                        this.emailInput.value = '';
                        
                        
                    } else {
                        this.showMessage(data.message || 'An error occurred. Please try again.', 'error');
                    }
                    
                } catch (error) {
                    console.error('Newsletter signup error:', error);
                    this.showMessage('An error occurred. Please try again.', 'error');
                } finally {
                    this.setLoading(false);
                }
            }

            validateEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }

            setLoading(loading) {
                this.submitButton.disabled = loading;
                this.submitButton.textContent = loading ? 'Subscribing...' : 'Subscribe';
                
                if (loading) {
                    this.submitButton.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    this.submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            showMessage(message, type = 'info') {
                if (!this.messageContainer) {
                    this.createMessageContainer();
                }

                this.messageContainer.textContent = message;
                this.messageContainer.className = `mt-2 text-sm ${this.getMessageClasses(type)}`;
                this.messageContainer.style.display = 'block';

                // Auto-hide success messages
                if (type === 'success') {
                    setTimeout(() => this.clearMessages(), 5000);
                }
            }

            getMessageClasses(type) {
                const classes = {
                    success: 'text-green-400',
                    error: 'text-red-400',
                    info: 'text-gray-300'
                };
                return classes[type] || classes.info;
            }

            clearMessages() {
                if (this.messageContainer) {
                    this.messageContainer.style.display = 'none';
                    this.messageContainer.textContent = '';
                }
            }

            createMessageContainer() {
                this.messageContainer = document.createElement('div');
                this.messageContainer.setAttribute('data-message', '');
                this.messageContainer.style.display = 'none';
                this.form.appendChild(this.messageContainer);
            }
        }

        // Auto-initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            new NewsletterSignup();
        });

        // Export for module usage
        if (typeof module !== 'undefined' && module.exports) {
            module.exports = NewsletterSignup;
        }
    </script>
</body>
</html>