@extends('layouts.app')

@section('title', '4Kiddos Blog - Parenting Tips & Event Updates')

@section('content')

    <!-- Blog Header Section -->
    <section class="relative py-24 lg:py-32 overflow-hidden">
        <!-- Dynamic Gradient Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900">
            <!-- Animated gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-tr from-purple-500/20 via-pink-500/10 to-indigo-500/20 animate-pulse"></div>
            <!-- Mesh pattern overlay -->
            <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 25% 25%, rgba(139, 92, 246, 0.1) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(236, 72, 153, 0.1) 0%, transparent 50%)">
            </div>
        </div>
        
        <!-- Floating Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -left-40 w-80 h-80 bg-gradient-to-r from-purple-400/20 to-pink-400/20 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
            <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-gradient-to-r from-indigo-400/20 to-purple-400/20 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
            <div class="absolute top-1/2 left-1/4 w-40 h-40 bg-gradient-to-r from-rose-400/20 to-pink-400/20 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-4000"></div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Content -->
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm font-medium mb-8 shadow-lg">
                    <div class="w-6 h-6 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center">
                        <span class="text-xs">📝</span>
                    </div>
                    <span>Expert Parenting Tips</span>
                </div>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold text-white mb-8 leading-tight">
                    The <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-400 via-purple-400 to-indigo-400 animate-gradient-x">4Kiddos</span> Blog
                </h1>
                <p class="text-xl text-purple-100 max-w-4xl mx-auto leading-relaxed">
                    Your go-to resource for parenting tips, event recaps, safety guides, and everything you need to make memories with your little ones.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Blog Content -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Featured Post -->
            @if($featuredPost)
            <div class="mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Featured Article</h2>
                <div class="relative overflow-hidden rounded-3xl bg-white shadow-2xl hover:shadow-3xl transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-r from-purple-400/10 to-pink-400/10"></div>
                    <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="aspect-video lg:aspect-square">
                            <img
                                src="{{ asset('storage/' . ($featuredPost->featured_image ?? 'images/placeholder.jpg')) }}"
                                alt="{{ $featuredPost->title }}"
                                class="w-full h-full object-cover">
                        </div>
                        <div class="p-8 lg:p-12 flex flex-col justify-center">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="px-3 py-1 text-sm font-medium rounded-full" 
                                      style="background-color: {{ $featuredPost->category->color }}20; color: {{ $featuredPost->category->color }};">
                                    {{ $featuredPost->category->name }}
                                </span>
                                <span class="text-gray-500 text-sm">{{ $featuredPost->read_time ?? 5 }} min read</span>
                            </div>
                            <h3 class="text-3xl font-bold text-gray-900 mb-4">{{ $featuredPost->title }}</h3>
                            <p class="text-gray-600 mb-6 leading-relaxed">
                                {{ $featuredPost->excerpt }}
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img
                                        src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face"
                                        alt="{{ $featuredPost->author->name }}"
                                        class="w-10 h-10 rounded-full">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $featuredPost->author->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $featuredPost->published_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('blog.show', $featuredPost->slug) }}" 
                                   class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-full hover:from-purple-600 hover:to-pink-600 transition-all duration-300 shadow-lg hover:shadow-xl">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Search and Categories Filter -->
            <div class="mb-12">
                <!-- Search Form -->
                <form method="GET" action="{{ route('blog.index') }}" class="mb-8">
                    <div class="max-w-md mx-auto">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Search articles..." 
                                   class="w-full px-6 py-3 pr-12 rounded-full border border-gray-200 focus:border-purple-400 focus:ring-4 focus:ring-purple-400/20 outline-none transition-all duration-300">
                            <button type="submit" 
                                    class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 text-gray-400 hover:text-purple-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Categories Filter -->
                <div class="flex flex-wrap gap-3 justify-center">
                    <a href="{{ route('blog.index') }}" 
                       class="px-6 py-3 font-medium rounded-full transition-all duration-300 {{ !request('category') ? 'bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-lg' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-purple-300 hover:text-purple-600' }}">
                        All Posts
                    </a>
                    @foreach($categories as $category)
                    <a href="{{ route('blog.index', ['category' => $category->slug]) }}" 
                       class="px-6 py-3 font-medium rounded-full transition-all duration-300 {{ request('category') == $category->slug ? 'text-white shadow-lg' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-purple-300 hover:text-purple-600' }}"
                       @if(request('category') == $category->slug)
                       style="background: linear-gradient(to right, {{ $category->color }}, {{ $category->color }}dd);"
                       @endif>
                        @if($category->icon)
                            <i class="{{ $category->icon }} mr-1"></i>
                        @endif
                        {{ $category->name }}
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Blog Posts Grid -->
            @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach($posts as $post)
                <article class="group relative bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                    <div class="aspect-video overflow-hidden">
                        <img
                            {{-- src="{{ $post->featured_image ?? 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=400&h=300&fit=crop' }}" --}}
                            src="{{ asset('storage/' . ($post->featured_image ?? 'images/placeholder.jpg')) }}"
                            alt="{{ $post->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 text-sm font-medium rounded-full" 
                                  style="background-color: {{ $post->category->color }}20; color: {{ $post->category->color }};">
                                @if($post->category->icon)
                                    <i class="{{ $post->category->icon }} mr-1"></i>
                                @endif
                                {{ $post->category->name }}
                            </span>
                            <span class="text-gray-500 text-sm">{{ $post->read_time ?? 5 }} min read</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors duration-300">
                            {{ $post->title }}
                        </h3>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            {{ Str::limit($post->excerpt, 100) }}
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <img
                                    {{-- src="{{ asset('storage/' . ($post->featured_image ?? 'images/placeholder.jpg')) }}" --}}
                                    src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face"
                                    alt="{{ $post->author->name }}"
                                    class="w-8 h-8 rounded-full">
                                <span class="text-sm text-gray-500">{{ $post->author->name }}</span>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-sm text-gray-500">{{ $post->published_at->diffForHumans() }}</span>
                                @if($post->views_count > 0)
                                <span class="text-xs text-gray-400">{{ $post->views_count }} views</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('blog.show', $post->slug) }}" 
                               class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium text-sm transition-colors">
                                Read More
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $posts->appends(request()->query())->links() }}
            </div>
            @else
            <!-- No Posts Found -->
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">No articles found</h3>
                <p class="text-gray-600 mb-8">Try adjusting your search or browse different categories.</p>
                <a href="{{ route('blog.index') }}" 
                   class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-full hover:from-purple-600 hover:to-pink-600 transition-all duration-300 shadow-lg hover:shadow-xl">
                    View All Posts
                </a>
            </div>
            @endif
        </div>
    </section>

    


@endsection