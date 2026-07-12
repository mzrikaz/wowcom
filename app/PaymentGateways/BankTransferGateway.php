<?php

namespace App\PaymentGateways;

use App\Models\Order;

class BankTransferGateway implements PaymentGateway
{
    public function initiate(Order $order): ?string
    {
        // No redirect needed — customer transfers manually.
        return null;
    }

    public function label(): string
    {
        return 'Bank Transfer';
    }

    public function instructions(): ?string
    {
        $bank = config('checkout.bank_transfer');

        return implode("\n", [
            'Please transfer the total amount to:',
            'Bank: '.$bank['bank_name'],
            'Account Name: '.$bank['account_name'],
            'Account Number: '.$bank['account_number'],
            'Branch: '.$bank['branch'],
            'Use your order number as the payment reference.',
        ]);
    }
}
