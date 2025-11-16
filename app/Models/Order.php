<?php
namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'order_number',
        'total_amount',
        'platform_fee',
        'host_earning',
        'payment_status',
        'payment_id',

    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'host_earning' => 'decimal:2',
        'payment_status' => PaymentStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    // public function payments(): HasMany
    // {
    //     return $this->hasMany(Payment::class);
    // }

    public function attendees()
    {
        return $this->hasManyThrough(
            \App\Models\EventAttendee::class,
            \App\Models\OrderItem::class,
            'order_id',        // Foreign key on OrderItem
            'order_item_id',   // Foreign key on EventAttendee
            'id',              // Local key on Order
            'id'               // Local key on OrderItem
        );
    }

}