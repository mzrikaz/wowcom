<?php

namespace App\Livewire\Orders;

use App\Contracts\Services\OrderServiceInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('View Order')]
class ViewOrder extends Component
{
    public Order $order;

    public string $selectedStatus;

    public string $selectedPaymentStatus;

    /**
     * Get the order service instance.
     */
    protected function orderService(): OrderServiceInterface
    {
        return App::make(OrderServiceInterface::class);
    }

    /**
     * Mount the component with the given order.
     */
    public function mount(Order $order): void
    {
        $this->order = $order->load('items.product');
        $this->selectedStatus = $order->status->value;
        $this->selectedPaymentStatus = $order->payment_status->value;
    }

    /**
     * Persist the updated order status.
     */
    public function updatedSelectedStatus(string $value): void
    {
        $this->order = $this->orderService()->updateStatus($this->order, OrderStatus::from($value));
        Flux::toast(variant: 'success', text: __('Order status updated.'));
    }

    /**
     * Persist the updated payment status.
     */
    public function updatedSelectedPaymentStatus(string $value): void
    {
        $this->order = $this->orderService()->updatePaymentStatus($this->order, PaymentStatus::from($value));
        Flux::toast(variant: 'success', text: __('Payment status updated.'));
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('livewire.orders.view-order', [
            'statuses' => OrderStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
        ]);
    }
}
