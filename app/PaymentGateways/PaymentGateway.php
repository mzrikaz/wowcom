<?php

namespace App\PaymentGateways;

use App\Models\Order;

interface PaymentGateway
{
    /**
     * Initiate payment for the given order.
     * Returns a redirect URL for redirect-based gateways, or null for offline methods.
     */
    public function initiate(Order $order): ?string;

    /**
     * Human-readable name shown in checkout.
     */
    public function label(): string;

    /**
     * Optional instructions shown to the customer at checkout (e.g. bank details).
     */
    public function instructions(): ?string;
}
