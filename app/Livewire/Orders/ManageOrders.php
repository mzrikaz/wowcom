<?php

namespace App\Livewire\Orders;

use App\Contracts\Services\OrderServiceInterface;
use App\Enums\OrderStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manage Orders')]
class ManageOrders extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    /**
     * Get the order service instance.
     */
    protected function orderService(): OrderServiceInterface
    {
        return App::make(OrderServiceInterface::class);
    }

    /**
     * Reset pagination when search query updates.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Reset pagination when status filter updates.
     */
    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    /**
     * Sort by the given field.
     */
    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $orders = $this->orderService()->list([
            'search' => $this->search,
            'status' => $this->status,
            'sortField' => $this->sortField,
            'sortDirection' => $this->sortDirection,
            'perPage' => 10,
        ]);

        return view('livewire.orders.manage-orders', [
            'orders' => $orders,
            'statuses' => OrderStatus::cases(),
        ]);
    }
}
