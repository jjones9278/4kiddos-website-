<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = [
        'user_id', 'balance', 'last_payout_at'
    ];

    protected $casts = [
        'last_payout_at' => 'datetime',
    ];

    // Wallet belongs to a user (host)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
