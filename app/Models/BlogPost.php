<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlogPost extends Model 
// implements HasMedia
{
    use HasFactory;
    // InteractsWithMedia;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'gallery',
        'blog_category_id',
        'author_id',
        'status',
        'published_at',
        'meta_data',
        'is_featured',
        'allow_comments',
        'read_time',
        'tags',
        'views_count',
    ];

    protected $casts = [
        'gallery' => 'array',
        'published_at' => 'datetime',
        // 'meta_data' => 'array',
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
        'tags' => 'array',
    ];

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(BlogComment::class)->where('status', 'approved');
    }

    public function views(): HasMany
    {
        return $this->hasMany(BlogPostView::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'blog_post_likes')->withTimestamps();
    }

    // Scopes
    public function scopePublished($query)
    {
        // Include scheduled posts whose publish time has come as "published"
        return $query->where(function ($q) {
            $q->where('status', 'published')
              ->orWhere(function ($q2) {
                  $q2->where('status', 'scheduled')
                     ->where('published_at', '<=', now());
              });
        });
        // return $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function ($q) use ($categorySlug) {
            $q->where('slug', $categorySlug);
        });
    }

    public function scopeByTag($query, $tag)
    {
        return $query->whereJsonContains('tags', $tag);
    }

    // Accessors & Mutators
    public function getReadTimeAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Calculate read time based on content (average 200 words per minute)
        $wordCount = str_word_count(strip_tags($this->content));
        return max(1, ceil($wordCount / 200));
    }

    public function getExcerptAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Generate excerpt from content if not provided
        return Str::limit(strip_tags($this->content), 150);
    }

    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        
        return $this->getFirstMediaUrl('featured_image');
    }

    // Media Library Collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('gallery')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    // public function registerMediaConversions(Media $media = null): void
    // {
    //     $this->addMediaConversion('thumb')
    //         ->width(300)
    //         ->height(200)
    //         ->sharpen(10);

    //     $this->addMediaConversion('hero')
    //         ->width(1200)
    //         ->height(600)
    //         ->sharpen(10);
    // }

    // Helper Methods
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
