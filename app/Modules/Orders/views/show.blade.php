@extends('layouts.app')

@section('title', 'Order '.$order->number())

@section('content')
<a href="{{ route('orders.index') }}" class="text-sm text-gray-600 hover:underline">&larr; My orders</a>

<div class="flex flex-wrap items-center justify-between gap-4 mt-2 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Order {{ $order->number() }}</h1>
        <p class="text-sm text-gray-500">Placed {{ $order->created_at->format('M d, Y g:i A') }}</p>
    </div>
    <span class="rounded bg-gray-100 px-3 py-1 text-sm capitalize">{{ $order->status }}</span>
</div>

<div class="grid md:grid-cols-3 gap-8">
    <div class="md:col-span-2 space-y-6">
        {{-- items, with the price saved at the time of the order --}}
        <section class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="px-4 py-2">Product</th>
                        <th class="px-4 py-2 text-right">Price</th>
                        <th class="px-4 py-2 text-right">Qty</th>
                        <th class="px-4 py-2 text-right">Line total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $item->product_name }}</td>
                            <td class="px-4 py-2 text-right">&#8369;{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                            <td class="px-4 py-2 text-right">&#8369;{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="bg-white rounded shadow p-4">
            <h2 class="font-semibold mb-2">Shipping address</h2>
            <p class="text-sm text-gray-600">{{ $order->shipping_address ?: 'No address saved for this order.' }}</p>
        </section>

        {{-- tracking from the Shipping team, shown once the order has a shipment --}}
        <section class="bg-white rounded shadow p-4">
            <h2 class="font-semibold mb-2">Tracking</h2>
            @if ($shipment)
                @if ($shipment->tracking_number)
                    <p class="text-sm">{{ $shipment->courier }} &middot; <span class="font-medium">{{ $shipment->tracking_number }}</span></p>
                @endif
                <p class="text-sm text-gray-600 capitalize">Status: {{ $shipment->status }}</p>
                @if ($shipment->shipped_at)
                    <p class="text-sm text-gray-600">Shipped {{ $shipment->shipped_at->format('M d, Y') }}</p>
                @endif
                @if ($shipment->delivered_at)
                    <p class="text-sm text-gray-600">Delivered {{ $shipment->delivered_at->format('M d, Y') }}</p>
                @endif
            @else
                <p class="text-sm text-gray-600">No tracking yet. It shows here once the order ships.</p>
            @endif
        </section>
    </div>

    <aside class="space-y-6">
        <section class="bg-white rounded shadow p-4 text-sm space-y-1">
            <h2 class="font-semibold mb-2 text-base">Totals</h2>
            <p class="flex justify-between"><span>Subtotal</span><span>&#8369;{{ number_format($order->subtotal, 2) }}</span></p>
            @if ($order->discount > 0)
                <p class="flex justify-between"><span>Discount ({{ $order->voucher_code }})</span><span>-&#8369;{{ number_format($order->discount, 2) }}</span></p>
            @endif
            <p class="flex justify-between"><span>Shipping</span><span>&#8369;{{ number_format($order->shipping_fee, 2) }}</span></p>
            <p class="flex justify-between font-bold text-base border-t pt-2"><span>Total</span><span>&#8369;{{ number_format($order->total, 2) }}</span></p>
        </section>

        <section class="bg-white rounded shadow p-4 text-sm">
            <h2 class="font-semibold mb-2 text-base">Payment</h2>
            <p>Method: <span class="uppercase">{{ $order->payment_method }}</span></p>
            <p class="capitalize">Status: {{ $payment?->status ?? 'not recorded' }}</p>
        </section>

        {{-- a pending order can still be cancelled by the customer --}}
        @if ($order->status === \App\Modules\Orders\Models\Order::PENDING)
            <form method="POST" action="{{ route('orders.cancel', $order) }}"
                  onsubmit="return confirm('Cancel order {{ $order->number() }}?')">
                @csrf
                <button class="w-full rounded border border-red-600 text-red-700 py-2 hover:bg-red-50">Cancel order</button>
            </form>
        @endif
    </aside>
</div>
@endsection
