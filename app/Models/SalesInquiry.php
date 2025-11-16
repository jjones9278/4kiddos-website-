<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'phone',
        'interest',
        'event_size',
        'message',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the human-readable interest name
     *
     * @return string
     */
    public function getInterestNameAttribute()
    {
        return [
            'event_management' => 'Event Management',
            'ticketing' => 'Ticketing Solution',
            'attendee_management' => 'Attendee Management',
            'payment_processing' => 'Payment Processing',
            'enterprise_solution' => 'Enterprise Solution',
            'other' => 'Other',
        ][$this->interest] ?? $this->interest;
    }

    /**
     * Get the human-readable event size name
     *
     * @return string
     */
    public function getEventSizeNameAttribute()
    {
        return [
            'small' => 'Small (< 100 attendees)',
            'medium' => 'Medium (100-500 attendees)',
            'large' => 'Large (500-1000 attendees)',
            'enterprise' => 'Enterprise (1000+ attendees)',
        ][$this->event_size] ?? $this->event_size;
    }
}
