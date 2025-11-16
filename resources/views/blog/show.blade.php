@extends('layouts.app')

@section('title', '4Kiddos Blog')

@section('content')

     <!-- Navigation Breadcrumb -->
    <nav class="bg-white border-b border-gray-200 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-2 text-sm text-gray-500">
                <a href="{{ route('blog.index') }}" class="hover:text-purple-600 transition-colors">Blog</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="#" class="hover:text-purple-600 transition-colors">{{ $post->category->name }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gray-900">{{ Str::limit($post->title, 50) }}</span>
            </div>
        </div>
    </nav>

    <div style="position: relative;">
        <div class="" style="position: absolute; right: 10px; top: 10px;">
        @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
                @endif
    </div>
    </div>

    <!-- Article Header -->
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Category & Meta Info -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center gap-4 mb-6">
                <span class="px-4 py-2 text-sm font-medium rounded-full" 
                      style="background-color: {{ $post->category->color }}20; color: {{ $post->category->color }};">
                    @if($post->category->icon)
                        <i class="{{ $post->category->icon }} mr-1"></i>
                    @endif
                    {{ $post->category->name }}
                </span>
                <span class="text-gray-500 text-sm">{{ $post->read_time ?? 5 }} min read</span>
                <span class="text-gray-500 text-sm">{{ $post->views_count }} views</span>
            </div>
            
            <!-- Title -->
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                {{ $post->title }}
            </h1>
            
            <!-- Excerpt -->
            <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                {{ $post->excerpt }}
            </p>
            
            <!-- Author Info -->
            <div class="flex items-center justify-center gap-4 mb-8">
                <img 
                {{-- src="https://images.unsplash.com/photo-1494790108755-2616b612b812?w=48&h=48&fit=crop&crop=face" --}}
                src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face"
                     alt="{{ $post->author->name }}"
                     class="w-12 h-12 rounded-full">
                <div class="text-left">
                    <p class="font-semibold text-gray-900">{{ $post->author->name }}</p>
                    <p class="text-sm text-gray-500">Published {{ $post->published_at->format('M j, Y') }} • {{ $post->published_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <!-- Featured Image -->
        @if($post->featured_image)
        <div class="aspect-video mb-12 rounded-2xl overflow-hidden shadow-xl">
            <img 
                {{-- src="{{ $post->featured_image }}"  --}}
                src="{{ asset('storage/' . ($post->featured_image ?? 'images/placeholder.jpg')) }}"
                 alt="{{ $post->title }}"
                 class="w-full h-full object-cover">
        </div>
        @endif

        <!-- Article Content -->
        <div class="prose prose-lg mx-auto mb-16">
            {!! $post->content !!}
        </div>

        <!-- Gallery -->
        @if($post->gallery && count($post->gallery) > 0)
        <div class="mb-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Gallery</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($post->gallery as $image)
                <div class="aspect-square rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                    <img src="{{ asset('storage/' . $image) }}" 
                         alt="Gallery image"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Tags -->
        @php $tags = explode(',', $post->tags); @endphp
        @if($post->tags && count($tags) > 0)
        <div class="border-t border-gray-200 pt-8 mb-12">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Tags</h4>
            <div class="flex flex-wrap gap-2">
                @php $tags = explode(',', $post->tags); @endphp
                @foreach($tags as $tag)
                <a href="{{ route('blog.index', ['tag' => $tag]) }}" 
                   class="px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full hover:bg-purple-100 hover:text-purple-700 transition-colors">
                    #{{ trim($tag) }}
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Social Share & Like -->
        <div class="border-t border-gray-200 pt-8 mb-12">
            {{-- <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <span class="text-gray-700 font-medium">Share this article:</span>
                    <div class="flex gap-2">
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ url()->current() }}" 
                           target="_blank"
                           class="p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" 
                           target="_blank"
                           class="p-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}" 
                           target="_blank"
                           class="p-2 bg-blue-700 text-white rounded-full hover:bg-blue-800 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                
            </div> --}}
        </div>
    </article>

    <!-- Comments Section -->
    @if($post->allow_comments)
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-8">
                Comments ({{ $comments->count() }})
            </h3>

            <!-- Comment Form -->
            <div class="mb-12 p-6 bg-gray-50 rounded-xl">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Leave a Comment</h4>
                
                {{-- @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
                @endif --}}

                <form action="{{ route('blog.comment', $post->slug) }}" method="POST">
                    @csrf
                    
                    @guest
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="guest_name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                            <input type="text" 
                                   id="guest_name" 
                                   name="guest_name" 
                                   value="{{ old('guest_name') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 @error('guest_name') border-red-500 @enderror">
                            @error('guest_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="guest_email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" 
                                   id="guest_email" 
                                   name="guest_email" 
                                   value="{{ old('guest_email') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 @error('guest_email') border-red-500 @enderror">
                            @error('guest_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    @endguest

                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Comment *</label>
                        <textarea id="content" 
                                  name="content" 
                                  rows="4"
                                  placeholder="Share your thoughts..."
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-lg hover:from-purple-600 hover:to-pink-600 transition-all duration-300">
                        Post Comment
                    </button>
                </form>
            </div>

            <!-- Comments List -->
            @if($comments->count() > 0)
            <div class="space-y-6">
                @foreach($comments as $comment)
                <div class="border-b border-gray-200 pb-6 last:border-b-0">
                    <!-- Main Comment -->
                    <div class="flex gap-4">
                        <img 
                            {{-- src="https://images.unsplash.com/photo-1494790108755-2616b612b812?w=40&h=40&fit=crop&crop=face" --}}
                            src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face"
                             alt="{{ $comment->user->name ?? $comment->guest_name }}"
                             class="w-10 h-10 rounded-full flex-shrink-0">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="font-semibold text-gray-900">
                                    {{ $comment->user->name ?? $comment->guest_name }}
                                </span>
                                <span class="text-sm text-gray-500">
                                    {{ $comment->created_at->diffForHumans() }}
                                </span>
                                @if($comment->status === 'pending')
                                <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
                                    Pending Approval
                                </span>
                                @endif
                            </div>
                            <p class="text-gray-700 leading-relaxed">{{ $comment->content }}</p>
                            
                            <!-- Reply Button -->
                            <button onclick="toggleReplyForm({{ $comment->id }})" 
                                    class="mt-2 text-sm text-purple-600 hover:text-purple-700 font-medium">
                                Reply
                            </button>

                            <!-- Reply Form -->
                            <div id="reply-form-{{ $comment->id }}" class="hidden mt-4 p-4 bg-gray-50 rounded-lg">
                                <form action="{{ route('blog.comment', $post->slug) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                    
                                    @guest
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <input type="text" 
                                               name="guest_name" 
                                               placeholder="Your name"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500">
                                        <input type="email" 
                                               name="guest_email" 
                                               placeholder="Your email"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500">
                                    </div>
                                    @endguest

                                    <textarea name="content" 
                                              rows="3"
                                              placeholder="Write your reply..."
                                              class="w-full px-3 py-2 mb-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"></textarea>
                                    
                                    <div class="flex gap-2">
                                        <button type="submit" 
                                                class="px-4 py-2 bg-purple-500 text-white text-sm rounded-lg hover:bg-purple-600 transition-colors">
                                            Reply
                                        </button>
                                        <button type="button" 
                                                onclick="toggleReplyForm({{ $comment->id }})"
                                                class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 transition-colors">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Replies -->
                    @if($comment->replies && $comment->replies->count() > 0)
                    <div class="ml-14 mt-6 space-y-4">
                        @foreach($comment->replies as $reply)
                        <div class="flex gap-4">
                            <img 
                            src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face"
                                 alt="{{ $reply->user->name ?? $reply->guest_name }}"
                                 class="w-8 h-8 rounded-full flex-shrink-0">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-medium text-gray-900">
                                        {{ $reply->user->name ?? $reply->guest_name }}
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        {{ $reply->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="text-gray-700">{{ $reply->content }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <p class="text-gray-500">No comments yet. Be the first to share your thoughts!</p>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- Related Posts -->
    @if($relatedPosts->count() > 0)
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-3xl font-bold text-gray-900 mb-12 text-center">Related Articles</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedPosts as $relatedPost)
                <article class="group bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
                    <div class="aspect-video overflow-hidden">
                        <img 
                        {{-- src="{{ $relatedPost->featured_image ?? 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=400&h=300&fit=crop' }}" --}}
                             src="{{ asset('storage/' . ($relatedPost->featured_image ?? 'images/placeholder.jpg')) }}"
                        alt="{{ $relatedPost->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 text-sm font-medium rounded-full" 
                                  style="background-color: {{ $relatedPost->category->color }}20; color: {{ $relatedPost->category->color }};">
                                {{ $relatedPost->category->name }}
                            </span>
                            <span class="text-gray-500 text-sm">{{ $relatedPost->read_time ?? 5 }} min read</span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors">
                            {{ $relatedPost->title }}
                        </h4>
                        <p class="text-gray-600 mb-4">
                            {{ Str::limit($relatedPost->excerpt, 100) }}
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">{{ $relatedPost->published_at->diffForHumans() }}</span>
                            <a href="{{ route('blog.show', $relatedPost->slug) }}" 
                               class="text-purple-600 hover:text-purple-700 font-medium text-sm transition-colors">
                                Read More →
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Back to Blog -->
    <div class="bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <a href="{{ route('blog.index') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-full hover:from-purple-600 hover:to-pink-600 transition-all duration-300 shadow-lg hover:shadow-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to All Post
            </a>
        </div>
    </div>

    <script>
        function toggleReplyForm(commentId) {
            const form = document.getElementById(`reply-form-${commentId}`);
            form.classList.toggle('hidden');
        }

        // Auto-hide success messages
        setTimeout(() => {
            const alerts = document.querySelectorAll('.bg-green-100');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);

        
    </script>

@endsection