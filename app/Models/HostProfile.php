<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_description',
        'phone_number',
        'website',
        "event_experience",
        'social_media_links',
        'profile_image',
        'approval_status', // pending, approved, rejected
        'rejection_reason',
        "terms_accepted"
    ];

    protected $casts = [
        'social_media_links' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
