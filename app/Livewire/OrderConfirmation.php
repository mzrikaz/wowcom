<?php

namespace App\Livewire;

use App\Contracts\Services\OrderServiceInterface;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Title('Order Details')]
#[Layout('layouts.storefront')]
class OrderConfirmation extends Component
{
    public Order $order;

    public function mount(string $orderNumber): void
    {
        $order = app(OrderServiceInterface::class)->find($orderNumber);

        if (! $order) {
            throw new NotFoundHttpException;
        }

        $this->order = $order;
    }

    public function render(): View
    {
        return view('livewire.order-confirmation', [
            'order' => $this->order,
        ]);
    }
}
