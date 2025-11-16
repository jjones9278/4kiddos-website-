<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Payment;
use App\Models\OrganizerPayout;
use App\Models\User;

class OrganizerBalanceService
{
    // Platform commission percentage (10%)
    const PLATFORM_FEE_PERCENTAGE = 0.10;

    public function calculateBalance($organizerId)
    {
        // Get all events organized by this user
        $eventIds = Event::where('organizer_id', $organizerId)->pluck('id');
        
        // Sum all successful payments for this organizer's events
        $totalRevenue = Payment::whereHas('order', function ($query) use ($eventIds) {
            $query->whereIn('event_id', $eventIds);
        })
        ->where('payment_status', 'successful')
        ->sum('payment_amount');
        
        // Calculate platform fees
        $platformFee = $totalRevenue * self::PLATFORM_FEE_PERCENTAGE;
        
        // Organizer's share
        $organizerShare = $totalRevenue - $platformFee;
        
        // Total already paid to organizer
        $totalPaid = OrganizerPayout::where('user_id', $organizerId)
            ->where('status', 'paid')
            ->sum('amount');
        
        // Remaining balance
        $remainingBalance = $organizerShare - $totalPaid;
        
        return [
            'total_revenue' => $totalRevenue,
            'platform_fee' => $platformFee,
            'organizer_share' => $organizerShare,
            'total_paid' => $totalPaid,
            'remaining_balance' => $remainingBalance
        ];
    }
}