<?php

// app/Http/Controllers/OrderController.php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function confirmation(Order $order)
    {
        // Make sure the order belongs to the authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if the order has been paid (UNCOMMENT THIS BLOCK TO FUNCTION PROPERLY)
        // if ($order->status !== 'paid') {
        //     return redirect()->route('payment.checkout', $order)
        //         ->with('error', 'This order has not been paid yet.');
        // }

        return view('orders.confirmation', compact('order'));
    }

    public function index()
    {
        // $orders = Order::where('user_id', auth()->id())
        //     ->orderBy('created_at', 'desc')
        //     ->paginate(10);
         $orders = Order::with('attendees')->where('user_id', auth()->id())->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Make sure the order belongs to the authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }
}
