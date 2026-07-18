<?php

namespace App\Contracts\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrderServiceInterface
{
    /**
     * Create an order from the current cart contents.
     *
     * @param  array<string, mixed>  $addressData
     */
    public function createFromCart(array $addressData, string $paymentMethod): Order;

    public function find(string $orderNumber): ?Order;

    public function updateStatus(Order $order, OrderStatus $status): Order;

    public function updatePaymentStatus(Order $order, PaymentStatus $status): Order;

    /**
     * @param  array{search?: string, status?: string, sortField?: string, sortDirection?: string, perPage?: int}  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator;
}
