<?php

namespace App\Livewire;

use App\Contracts\Services\CartServiceInterface;
use App\Contracts\Services\OrderServiceInterface;
use App\Enums\PaymentMethod;
use App\Mail\OrderConfirmationMail;
use App\Models\Address;
use App\PaymentGateways\BankTransferGateway;
use App\PaymentGateways\CodGateway;
use App\PaymentGateways\PayHereGateway;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Checkout')]
#[Layout('layouts.storefront')]
class Checkout extends Component
{
    public int $step = 1;

    // Address fields
    public string $name = '';

    public string $phone = '';

    public string $addressLine1 = '';

    public string $addressLine2 = '';

    public string $city = '';

    public string $state = '';

    public string $postalCode = '';

    public string $country = 'LK';

    public bool $saveAddress = false;

    public string $selectedAddressId = '';

    // Payment
    public string $paymentMethod = 'cod';

    // Result
    public ?string $orderNumber = null;

    public function mount(): void
    {
        // Pre-fill from default address for authenticated users
        if (Auth::check()) {
            $default = Auth::user()->addresses()->where('is_default', true)->first();
            if ($default) {
                $this->fillFromAddress($default);
                $this->selectedAddressId = $default->id;
            }
        }
    }

    public function selectAddress(string $id): void
    {
        $address = Auth::user()->addresses()->findOrFail($id);
        $this->fillFromAddress($address);
        $this->selectedAddressId = $id;
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validateAddress();
        }

        $this->step++;
    }

    public function prevStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function placeOrder(): void
    {
        $this->validateAddress();
        $this->validatePayment();

        $addressData = [
            'name' => $this->name,
            'phone' => $this->phone,
            'address_line_1' => $this->addressLine1,
            'address_line_2' => $this->addressLine2 ?: null,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
        ];

        if ($this->saveAddress && Auth::check()) {
            $this->persistAddress($addressData);
        }

        $order = app(OrderServiceInterface::class)->createFromCart($addressData, $this->paymentMethod);

        // Send confirmation email
        $email = Auth::user()?->email;
        if ($email) {
            Mail::to($email)->queue(new OrderConfirmationMail($order));
        }

        if ($this->paymentMethod === PaymentMethod::PayHere->value) {
            $this->dispatch('payhere:start', params: (new PayHereGateway)->checkoutParams($order));
        }

        $this->orderNumber = $order->order_number;
        $this->step = 3;
    }

    public function render(): View
    {
        $cart = app(CartServiceInterface::class)->current();
        $items = $cart->items()->with('product')->get();
        $subtotal = $items->sum(fn ($i) => $i->quantity * $i->product->sale_price);

        $savedAddresses = Auth::check()
            ? Auth::user()->addresses()->get()
            : collect();

        $bankGateway = new BankTransferGateway;
        $codGateway = new CodGateway;

        return view('livewire.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'savedAddresses' => $savedAddresses,
            'bankInstructions' => $bankGateway->instructions(),
            'paymentMethods' => [
                PaymentMethod::Cod->value => $codGateway->label(),
                PaymentMethod::BankTransfer->value => $bankGateway->label(),
                PaymentMethod::PayHere->value => (new PayHereGateway)->label(),
            ],
        ]);
    }

    private function validateAddress(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'addressLine1' => 'required|string|max:255',
            'addressLine2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postalCode' => 'required|string|max:20',
            'country' => 'required|string|max:5',
        ]);
    }

    private function validatePayment(): void
    {
        $this->validate([
            'paymentMethod' => 'required|in:cod,bank_transfer,payhere',
        ]);
    }

    private function fillFromAddress(Address $address): void
    {
        $this->name = $address->name;
        $this->phone = $address->phone;
        $this->addressLine1 = $address->address_line_1;
        $this->addressLine2 = $address->address_line_2 ?? '';
        $this->city = $address->city;
        $this->state = $address->state;
        $this->postalCode = $address->postal_code;
        $this->country = $address->country;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function persistAddress(array $data): void
    {
        $user = Auth::user();

        // If no default exists, make this the default
        $isFirst = $user->addresses()->count() === 0;

        $user->addresses()->create(array_merge($data, [
            'is_default' => $isFirst,
        ]));
    }
}
