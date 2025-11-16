<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

// class OrderPaymentMetricsWidget extends ChartWidget
// {
//     protected static ?string $heading = 'Payment Method Distribution';
//     protected static ?string $pollingInterval = '30m';
    
//     protected function getData(): array
//     {
//         $paymentMethods = Order::select('payment_method', DB::raw('count(*) as total'))
//             ->where('status', 'paid')
//             ->groupBy('payment_method')
//             ->pluck('total', 'payment_method')
//             ->toArray();
            
//         $labels = [
//             'credit_card' => 'Credit Card',
//             'paypal' => 'PayPal',
//             'bank_transfer' => 'Bank Transfer',
//             'cash' => 'Cash',
//         ];
        
//         $colors = [
//             'credit_card' => '#10B981',
//             'paypal' => '#3B82F6', 
//             'bank_transfer' => '#8B5CF6',
//             'cash' => '#F59E0B',
//         ];
        
//         $data = [];
//         $backgroundColors = [];
//         $formattedLabels = [];
        
//         foreach ($labels as $key => $label) {
//             if (isset($paymentMethods[$key]) && $paymentMethods[$key] > 0) {
//                 $data[] = $paymentMethods[$key];
//                 $backgroundColors[] = $colors[$key] ?? '#6366F1';
//                 $formattedLabels[] = $label;
//             }
//         }

//         return [
//             'datasets' => [
//                 [
//                     'label' => 'Orders',
//                     'data' => $data,
//                     'backgroundColor' => $backgroundColors,
//                 ],
//             ],
//             'labels' => $formattedLabels,
//         ];
//     }
    
//     protected function getType(): string
//     {
//         return 'pie';
//     }
// }