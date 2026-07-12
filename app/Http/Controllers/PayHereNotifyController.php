<?php

namespace App\Http\Controllers;

use App\Contracts\Services\OrderServiceInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\PaymentGateways\PayHereGateway;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PayHereNotifyController extends Controller
{
    public function __invoke(Request $request, OrderServiceInterface $orders, PayHereGateway $gateway): Response
    {
        $payload = $request->all();

        if (! $gateway->verifyNotification($payload)) {
            return response('Invalid signature', 400);
        }

        $order = $orders->find($payload['order_id']);

        if (! $order) {
            return response('Order not found', 404);
        }

        // PayHere status codes: 2 = success, 0 = pending, -1 = cancelled, -2 = failed, -3 = chargedback
        $statusCode = (int) ($payload['status_code'] ?? 0);

        match ($statusCode) {
            2 => $orders->updatePaymentStatus($order, PaymentStatus::Paid),
            -1, -2 => $orders->updatePaymentStatus($order, PaymentStatus::Failed),
            -3 => $orders->updatePaymentStatus($order, PaymentStatus::Refunded),
            default => null,
        };

        if ($statusCode === 2) {
            $orders->updateStatus($order, OrderStatus::Processing);
            $order->update(['payhere_order_id' => $payload['payhere_order_id'] ?? null]);
        }

        return response('OK', 200);
    }
}
