<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cod = 'cod';
    case BankTransfer = 'bank_transfer';
    case PayHere = 'payhere';

    public function label(): string
    {
        return match ($this) {
            self::Cod => 'Cash on Delivery',
            self::BankTransfer => 'Bank Transfer',
            self::PayHere => 'PayHere',
        };
    }
}
