<?php

namespace App\PaymentGateways;

use App\Models\Order;

class PayHereGateway implements PaymentGateway
{
    public function initiate(Order $order): ?string
    {
        // Build and return the PayHere hosted checkout URL.
        // The actual redirect is handled in the Checkout component.
        return $this->buildCheckoutUrl($order);
    }

    public function label(): string
    {
        return 'PayHere (Card / Online Banking)';
    }

    public function instructions(): ?string
    {
        return 'You will be redirected to PayHere to complete your payment securely.';
    }

    /**
     * Build the PayHere sandbox/live hosted checkout URL with all required params.
     *
     * @return array<string, string>
     */
    public function checkoutParams(Order $order): array
    {
        $merchantId = config('payhere.merchant_id');
        $merchantSecret = config('payhere.merchant_secret');
        $address = $order->shipping_address;

        $hash = $this->generateHash($merchantId, $order->order_number, $order->total, 'LKR', $merchantSecret);

        return [
            'sandbox' => config('payhere.sandbox'),
            'merchant_id' => $merchantId,
            'return_url' => route('checkout.payhere.return'),
            'cancel_url' => route('checkout.payhere.cancel'),
            'notify_url' => route('payhere.notify'),
            'order_id' => $order->order_number,
            'items' => config('app.name').' Order '.$order->order_number,
            'currency' => 'LKR',
            'amount' => number_format((float) $order->total, 2, '.', ''),
            'first_name' => $address['name'] ?? '',
            'last_name' => '',
            'email' => $order->user?->email ?? 'guest@checkout.com',
            'phone' => $address['phone'] ?? '',
            'address' => ($address['address_line_1'] ?? '').($address['address_line_2'] ? ', '.$address['address_line_2'] : ''),
            'city' => $address['city'] ?? '',
            'country' => $address['country'] ?? 'Sri Lanka',
            'hash' => $hash,
        ];
    }

    /**
     * Verify the hash in a PayHere notification.
     */
    public function verifyNotification(array $payload): bool
    {
        $merchantId = config('payhere.merchant_id');
        $merchantSecret = config('payhere.merchant_secret');

        $localHash = strtoupper(md5(
            $merchantId.
            $payload['order_id'].
            $payload['payhere_amount'].
            $payload['payhere_currency'].
            $payload['status_code'].
            strtoupper(md5($merchantSecret))
        ));

        return $localHash === $payload['md5sig'];
    }

    /**
     * Generate PayHere payment hash.
     */
    public function generateHash(string $merchantId, string $orderId, string|float $amount, string $currency, string $merchantSecret): string
    {
        return strtoupper(md5(
            $merchantId.
            $orderId.
            number_format((float) $amount, 2, '.', '').
            $currency.
            strtoupper(md5($merchantSecret))
        ));
    }

    private function buildCheckoutUrl(Order $order): string
    {
        $baseUrl = config('payhere.sandbox')
            ? 'https://sandbox.payhere.lk/pay/checkout'
            : 'https://www.payhere.lk/pay/checkout';

        return $baseUrl.'?'.http_build_query($this->checkoutParams($order));
    }
}
