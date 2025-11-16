<?php

namespace App\Models;

// use App\Models\Category;
// use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'venue',
        'start_date',
        'end_date',
        'category_id',
        'image',
        'status',
        'organizer_id',
        'max_attendees',
        'event_mode',
        'age_range'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(EventAttendee::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Add this method to access attendee users directly
    // public function attendeeUsers(): BelongsToMany
    // {
    //     return $this->belongsToMany(User::class, 'event_attendees')
    //                 ->withPivot(['status', 'check_in_time', 'ticket_id', 'notes'])
    //                 ->withTimestamps();
    // }
}
