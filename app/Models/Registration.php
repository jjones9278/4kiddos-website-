<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'ticket_id',
        'status',
    ];

    // Relationship: A registration belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: A registration belongs to one event
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // Relationship: A registration has one ticket
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    // Relationship: A registration can have many payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}

