<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Enums\TransactionType;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\Wallet;
use App\Models\OrderItem;
use App\Models\Transaction;
use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PaymentService{
    protected $platformFeePercentage = 10; // 10%
    
    public function processOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            // Calculate totals
            $totalAmount = 0;

            // dd($data['tickets']);

            foreach (array_filter($data['tickets'], 'is_array') as $ticketData) {
                $ticket = Ticket::findOrFail(intval($ticketData['ticket_id']));
                $totalAmount += $ticketData['price'] * $ticketData['quantity'];
            }
            
            
            $platformFee = $totalAmount * ($this->platformFeePercentage / 100);
            $hostEarning = $totalAmount - $platformFee;
            
            // Create order
            $order = Order::create([
                'event_id' => $data['event_id'],
                'user_id' => $data['user_id'],
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'total_amount' => $totalAmount,
                'platform_fee' => $platformFee,
                'host_earning' => $hostEarning,
                'payment_status' => PaymentStatus::Pending,
            ]);
            
            // Create order items
            foreach (array_filter($data['tickets'], 'is_array') as $ticketData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_id' => intval($ticketData['ticket_id']),
                    'quantity' => intval($ticketData['quantity']),
                    'price' => floatval($ticketData['price']),
                ]);

                // Update ticket quantity
                $ticket->quantity -= intval($ticketData['quantity']);
                $ticket->save();
                
            }
            
            return $order;
        });
    }

    public function confirmPayment(Order $order, string $paymentId, $paymentMethod): void
    {
        DB::transaction(function () use ($order, $paymentId, $paymentMethod) {


            // Update order
            $order->payment_status = PaymentStatus::Paid;
            $order->payment_method = $paymentMethod;
            $order->payment_id = $paymentId;
            $order->save();

            // dd($order);
            
            
            
            // Update ticket inventory
            foreach ($order->items as $item) {
                $item->ticket->increment('sold', $item->quantity);
            }

            
            // Update host wallet
            $wallet = $order->event->organizer->wallet;
           
            if (!$wallet) {
                $wallet = Wallet::create([
                    'user_id' => $order->event->organizer_id,
                    'balance' => 0,
                ]);
                
            }

            
            $wallet->increment('balance', $order->host_earning);

            $hostId = $order->event->organizer_id;

            Transaction::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'type' => TransactionType::Purchase,
                'amount' => $order->total_amount,
                'note' => 'Payment for order #' . $order->order_number,
            ]);
            
            Transaction::create([
                'user_id' => $hostId,
                'order_id' => $order->id,
                'type' => TransactionType::Earning,
                'amount' => $order->host_earning,
                'note' => "Host earnings from Order #{$order->order_number} for Event: {$order->event->title}",

            ]);
            
            Transaction::create([
                'user_id' => 1, // admin user ID
                'order_id' => $order->id,
                'type' => TransactionType::PlatformFee,
                'amount' => $order->platform_fee,
                'note' => 'Platform fee from order #' . $order->order_number,
            ]);

        });
        
    }

    public function processRefund(Order $order): void
    {
        // DB::transaction(function () use ($order) {
            // Update order status
            $order->update([
                'payment_status' => PaymentStatus::Refunded,
            ]);
            
            // Create refund transaction
            Transaction::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'type' => TransactionType::Refund,
                'amount' => $order->total_amount,
                'note' => "Refund for Order #{$order->id}",
            ]);
            
            // Update ticket inventory
            foreach ($order->items as $item) {
                $item->ticket->decrement('sold', $item->quantity);
                $item->ticket->increment('quantity', $item->quantity);
            }
            
            // Update host wallet if sufficient balance
            $wallet = $order->event->organizer->wallet;
            if ($wallet && $wallet->balance >= $order->host_earning) {
                $wallet->decrement('balance', $order->host_earning);
            }
        // });
    }

    public function processPayout(array $data): \App\Models\OrganizerPayout
    {
        return DB::transaction(function () use ($data) {
            $user = \App\Models\User::findOrFail($data['user_id']);
            $wallet = $user->wallet;
            
            if (!$wallet || $wallet->balance < $data['amount']) {
                Notification::make()->title('Insufficient balance for paypout')->danger()->send();
                new Halt('');
                // throw new \Exception('Insufficient balance for payout');
            }
            
            // Create payout record
            $payout = \App\Models\OrganizerPayout::create([
                'user_id' => $data['user_id'],
                'amount' => $data['amount'],
                'method' => $data['method'],
                'status' => 'pending',
            ]);
            
            // Reduce wallet balance
            $wallet->decrement('balance', $data['amount']);
            
            return $payout;
        });
    }

    public function confirmPayout(\App\Models\OrganizerPayout $payout): void
    {
        // DB::transaction(function () use ($payout) {
            $payout->update([
                'status' => 'completed',
                'processed_at' => now(),
            ]);
            
            // Create transaction
            Transaction::create([
                'user_id' => $payout->user_id,
                'type' => TransactionType::Payout,
                'amount' => $payout->amount,
                'note' => "Payout #{$payout->id} processed via {$payout->method}",
            ]);
            
            // Update wallet last payout timestamp
            $payout->user->wallet->update([
                'last_payout_at' => now(),
            ]);
        // });
    }
    


}