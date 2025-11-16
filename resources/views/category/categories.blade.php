@extends('layouts.app')

@section('title', 'Category Listing')

@section('content')
    <section class="mt-12 bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-8 md:px-12 lg:px-16 w-full">
        {{-- Main Categories Section --}}
        <div class="mb-16 relative max-w-7xl mx-auto">
            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 pb-6">
                <div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-2">Popular Categories</h2>
                    <p class="text-gray-600 text-lg">Explore our most popular categories</p>
                </div>
                <div class="flex gap-3 mt-4 md:mt-0">
                  
                    
                    {{-- <a href="#"
                        class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg shadow transition-colors duration-300">
                        Category Listing
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a> --}}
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
                            <h3 class="text-white text-2xl font-bold mb-2">{{ $category['name'] }}</h3>
                            {{-- <div
                                class="flex items-center transform translate-y-8 opacity-0 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                                <a href="#"
                                    class="text-white flex items-center text-sm font-medium mt-2 hover:underline">
                                    Explore Category
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div> --}}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

      
    </section>
@endsection