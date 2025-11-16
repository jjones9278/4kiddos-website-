<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::published()
            ->with(['category', 'author'])
            ->latest('published_at');

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Filter by tag
        if ($request->has('tag') && $request->tag) {
            $query->byTag($request->tag);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(9);
        $featuredPost = BlogPost::published()->featured()->latest('published_at')->first();
        $categories = BlogCategory::where('is_active', true)->orderBy('sort_order')->get();
        // dd($featuredPost);

        return view('blog.index', compact('posts', 'featuredPost', 'categories'));
    }

    public function show(BlogPost $post)
    {
        // Check if post is published
        if ($post->status !== 'published' || $post->published_at > now()) {
            abort(404);
        }

        // Increment views
        $this->recordView($post);

        // Get related posts
        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where('blog_category_id', $post->blog_category_id)
            ->latest('published_at')
            ->limit(3)
            ->get();

            // dd($relatedPosts->count());

        // Get approved comments
        $comments = $post->comments()
            ->approved()
            ->with(['user', 'replies' => function ($query) {
                $query->approved()->with('user');
            }])
            ->whereNull('parent_id')
            ->latest()
            ->get();

        return view('blog.show', compact('post', 'relatedPosts', 'comments'));
    }

    public function category(BlogCategory $category)
    {
        $posts = BlogPost::published()
            ->where('blog_category_id', $category->id)
            ->with(['author'])
            ->latest('published_at')
            ->paginate(9);

        return view('blog.category', compact('category', 'posts'));
    }

    public function storeComment(Request $request, BlogPost $post)
    {
        // Inject user_id if the user is authenticated
        $data = $request->all();
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }
        $validator = Validator::make($data, [
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:blog_comments,id',
            'guest_name' => 'required_without:user_id|string|max:100',
            'guest_email' => 'required_without:user_id|email|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        
        $comment = new BlogComment();
        $comment->blog_post_id = $post->id;
        $comment->content = $data['content'];
        $comment->parent_id = $data['parent_id'] ?? null;

        if (auth()->check()) {
            $comment->user_id = auth()->id();
        } else {
            $comment->guest_name = $data['guest_name'];
            $comment->guest_email = $data['guest_email'];
        }

        $comment->save();

        return redirect()->back()->with('success', 'Comment submitted and pending approval.');
    }

   

    private function recordView(BlogPost $post)
    {
        $ipAddress = request()->ip();
        $userAgent = request()->userAgent();

        // Check if this IP already viewed this post today
        $existingView = $post->views()
            ->where('ip_address', $ipAddress)
            ->where('viewed_at', '>=', now()->startOfDay())
            ->first();

        if (!$existingView) {
            $post->views()->create([
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'user_id' => auth()->id(),
                'viewed_at' => now(),
            ]);

            $post->incrementViews();
        }
    }

    // public function toggleLike(BlogPost $post)
    // {
    //     $user = auth()->user();
        
    //     $existingLike = $post->likes()->where('user_id', $user->id)->first();
    //     // dd($existingLike);

    //     if ($existingLike) {
    //         $existingLike->delete();
    //         $message = 'Post unliked';
    //         $liked = false;
    //     } else {
    //         $post->likes()->create(['user_id' => $user->id]);
    //         $message = 'Post liked';
    //         $liked = true;
    //     }

    //     $likesCount = $post->likes()->count();

    //     // Handle AJAX requests
    //     if (request()->ajax()) {
    //         return response()->json([
    //             'status' => 'success',
    //             'message' => $message,
    //             'likes_count' => $likesCount,
    //             'user_liked' => $liked,
    //             'formatted_count' => $this->formatLikesCount($likesCount)
    //         ]);
    //     }

    //     // Handle regular form submissions
    //     return redirect()->back()->with('success', $message);
    // }

    /**
     * Format likes count for display (e.g., 1.2K, 5.6M)
     */
    // private function formatLikesCount($count)
    // {
    //     if ($count < 1000) {
    //         return (string) $count;
    //     } elseif ($count < 1000000) {
    //         return round($count / 1000, 1) . 'K';
    //     } else {
    //         return round($count / 1000000, 1) . 'M';
    //     }
    // }
}
