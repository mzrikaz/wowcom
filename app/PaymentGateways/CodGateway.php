<?php

namespace App\PaymentGateways;

use App\Models\Order;

class CodGateway implements PaymentGateway
{
    public function initiate(Order $order): ?string
    {
        // No redirect needed — payment collected on delivery.
        return null;
    }

    public function label(): string
    {
        return 'Cash on Delivery';
    }

    public function instructions(): ?string
    {
        return 'Pay with cash when your order is delivered.';
    }
}
