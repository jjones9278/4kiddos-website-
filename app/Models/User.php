<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasRoles;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
        'function',
        'stripe_customer_id', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function blogPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'author_id');
    }

    public function blogComments(): HasMany
    {
        return $this->hasMany(BlogComment::class);
    }

    public function hostProfile()
    {
        return $this->hasOne(HostProfile::class);
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function hostOrders()
{
    return $this->hasManyThrough(Order::class, Event::class, 'organizer_id', 'event_id');
}

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function eventAttendees(): HasMany
    {
        return $this->hasMany(EventAttendee::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // public function reviews(): HasMany
    // {
    //     return $this->hasMany(EventReview::class);
    // }

    // Add this method to access attended events directly
    // public function attendedEvents(): BelongsToMany
    // {
    //     return $this->belongsToMany(Event::class, 'event_attendees')
    //                 ->withPivot(['status', 'check_in_time', 'ticket_id', 'notes'])
    //                 ->withTimestamps();
    // }

    /**
     * Get events organized by this user
     */
    public function organizedEvents()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    /**
     * Check if user is an organizer of any events
     */
    public function isOrganizer()
    {
        return $this->organizedEvents()->exists();
    }

    public function payouts()
    {
        return $this->hasMany(OrganizerPayout::class);
    }

    public function isAdmin(): bool
    {
        return $this->function === 'admin';
    }
    
    public function isHost(): bool
    {
        return $this->function === 'host';
    }
    
    public function isAttendee(): bool
    {
        return $this->function === 'attendee';
    }

    /**
     * Used by Filament to display the user's avatar in the topbar/profile.
     */
    public function getFilamentAvatarUrl(): ?string
    {
        if (! empty($this->profile_image)) {
            return asset('storage/' . ltrim($this->profile_image, '/'));
        }

        return null;
    }
}
