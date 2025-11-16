<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id', 'order_id', 'type', 'amount', 'note'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'type' => TransactionType::class,
    ];

    // Transaction belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Transaction may belong to an order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
