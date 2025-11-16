<?php

namespace App\Enums;

enum TransactionType: string
{
    case Purchase = 'purchase';
    case Payout = 'payout';
    case Refund = 'refund';
    case Earning = 'earning';
    case PlatformFee = 'platform_fee';
}
