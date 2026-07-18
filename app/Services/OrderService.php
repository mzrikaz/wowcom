<?php

namespace App\Services;

use App\Contracts\Services\CartServiceInterface;
use App\Contracts\Services\OrderServiceInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderService implements OrderServiceInterface
{
    public function __construct(private CartServiceInterface $cart) {}

    /**
     * Create an order from the current cart, snapshot address, clear cart.
     *
     * @param  array<string, mixed>  $addressData
     */
    public function createFromCart(array $addressData, string $paymentMethod): Order
    {
        $cart = $this->cart->current();
        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            throw new \RuntimeException('Cannot create order from an empty cart.');
        }

        $subtotal = $items->sum(fn ($item) => $item->quantity * $item->product->sale_price);
        $total = $subtotal; // shipping / discount added later

        $order = DB::transaction(function () use ($addressData, $paymentMethod, $items, $subtotal, $total) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $this->generateOrderNumber(),
                'status' => OrderStatus::Pending,
                'payment_method' => PaymentMethod::from($paymentMethod),
                'payment_status' => PaymentStatus::Unpaid,
                'shipping_address' => $addressData,
                'subtotal' => $subtotal,
                'shipping_fee' => 0,
                'discount' => 0,
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'unit_price' => $item->product->sale_price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->quantity * $item->product->sale_price,
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        return $order;
    }

    public function find(string $orderNumber): ?Order
    {
        return Order::with('items.product')
            ->where('order_number', $orderNumber)
            ->first();
    }

    public function updateStatus(Order $order, OrderStatus $status): Order
    {
        $order->update(['status' => $status]);

        return $order;
    }

    public function updatePaymentStatus(Order $order, PaymentStatus $status): Order
    {
        $order->update(['payment_status' => $status]);

        return $order;
    }

    /**
     * @param  array{search?: string, status?: string, sortField?: string, sortDirection?: string, perPage?: int}  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? '';
        $status = $filters['status'] ?? '';
        $sortField = $filters['sortField'] ?? 'created_at';
        $sortDirection = $filters['sortDirection'] ?? 'desc';
        $perPage = $filters['perPage'] ?? 20;

        return Order::with('user')
            ->when($search, fn ($q) => $q->where('order_number', 'like', "%{$search}%"))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy($sortField, $sortDirection)
            ->paginate($perPage);
    }

    private function generateOrderNumber(): string
    {
        $count = Order::count() + 1;

        return 'ORD-'.str_pad((string) $count, 6, '0', STR_PAD_LEFT);
    }
}
