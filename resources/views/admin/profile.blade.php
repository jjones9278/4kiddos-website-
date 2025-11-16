@extends('layouts.app')

@section('content')
<div class="container max-w-xl mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6">Profile</h2>
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded p-6 space-y-6">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block font-medium mb-1">Name</label>
            <div class="relative rounded-lg shadow-sm border-2 border-blue-400 focus-within:border-blue-600 transition duration-200">
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    class="form-input w-full px-4 py-2 rounded-lg border-none focus:ring-0 bg-blue-50 text-gray-900 placeholder-gray-400"
                    value="{{ old('name', auth()->user()->name) }}" 
                    required
                    placeholder="Enter your name"
                >
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 4.797.755 6.879 2.047M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            @error('name')
                <div class="text-red-500 text-sm mt-1 border border-red-300 rounded px-2 py-1 bg-red-50">{{ $message }}</div>
            @enderror
        </div>

        {{-- Profile Image --}}
        <div>
            <label for="profile_image" class="block font-medium mb-1">Profile Image</label>
            <div class="flex items-center space-x-4">
                <div class="relative group">
                    @php
                        $avatarUrl = Auth::user()->getFilamentAvatarUrl();
                    @endphp
                    <div class="w-24 h-24 rounded-full border-4 border-blue-300 shadow-lg overflow-hidden flex items-center justify-center bg-gradient-to-tr from-blue-100 to-purple-100">
                        @if($avatarUrl && filter_var($avatarUrl, FILTER_VALIDATE_URL))
                            <img src="{{ $avatarUrl }}" alt="Profile Image" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        @else
                            <span class="text-4xl font-bold text-blue-600">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        @endif
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 flex items-center justify-center transition duration-200">
                            <span class="text-white text-xs opacity-0 group-hover:opacity-100 transition">Change</span>
                        </div>
                    </div>
                </div>
                <div class="flex-1">
                    <input 
                        type="file" 
                        name="profile_image" 
                        id="profile_image" 
                        class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100
                            transition"
                        accept="image/*"
                    >
                    <p class="text-xs text-gray-500 mt-1">PNG, JPG, or GIF (max 2MB)</p>
                    @error('profile_image')
                        <div class="text-red-500 text-sm mt-1 border border-red-300 rounded px-2 py-1 bg-red-50">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Password --}}
        <div class="mt-8">
            <div class="flex items-center mb-4">
                <svg class="h-6 w-6 text-blue-500 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3zm0 2c-2.67 0-8 1.34-8 4v2a2 2 0 002 2h12a2 2 0 002-2v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-800">Change Password</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block font-medium mb-1 text-blue-700">
                        <span class="flex items-center">
                            <svg class="h-4 w-4 mr-1 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3z"/>
                            </svg>
                            New Password
                        </span>
                        <span class="text-gray-400 text-xs ml-1">(leave blank to keep current)</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" class="form-input w-full pr-10 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" autocomplete="new-password" placeholder="Enter new password">
                        <button type="button" tabindex="-1" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-blue-500 focus:outline-none" onclick="togglePassword('password')">
                            <svg id="eye-password" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-red-500 text-sm mt-1 border border-red-300 rounded px-2 py-1 bg-red-50 flex items-center">
                            <svg class="h-4 w-4 mr-1 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-12.728 12.728M5.636 5.636l12.728 12.728"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block font-medium mb-1 text-blue-700">
                        <span class="flex items-center">
                            <svg class="h-4 w-4 mr-1 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3z"/>
                            </svg>
                            Confirm New Password
                        </span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input w-full pr-10 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" autocomplete="new-password" placeholder="Confirm new password">
                        <button type="button" tabindex="-1" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-blue-500 focus:outline-none" onclick="togglePassword('password_confirmation')">
                            <svg id="eye-password_confirmation" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="mt-8 flex items-center">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg shadow-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-200 flex items-center">
                    <svg class="h-5 w-5 mr-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Profile
                </button>
                <span class="ml-4 text-xs text-gray-400">Your password is securely encrypted.</span>
            </div>
        </div>
        <script>
            function togglePassword(id) {
                const input = document.getElementById(id);
                const eye = document.getElementById('eye-' + id);
                if (input.type === "password") {
                    input.type = "text";
                    eye.classList.add('text-blue-500');
                } else {
                    input.type = "password";
                    eye.classList.remove('text-blue-500');
                }
            }
        </script>
    </form>
</div>
@endsection
