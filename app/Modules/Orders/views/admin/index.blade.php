@extends('layouts.app')

@section('title', 'Orders')

@section('content')
{{-- admin menu from the Dashboard module (shows once it is merged) --}}
@includeIf('dashboard::partials.admin-menu')

<h1 class="text-2xl font-bold mb-2">Orders</h1>
<p class="text-sm text-gray-500 mb-6">The dropdown only lists the statuses an order is allowed to move to.</p>

@if ($orders->isEmpty())
    <p>No orders yet.</p>
@else
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2">Order</th>
                    <th class="px-4 py-2">Customer</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Payment</th>
                    <th class="px-4 py-2 text-right">Total</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    @php($next = \App\Modules\Orders\Models\Order::TRANSITIONS[$order->status] ?? [])
                    <tr class="border-t">
                        <td class="px-4 py-2 font-medium">{{ $order->number() }}</td>
                        <td class="px-4 py-2">{{ $order->user?->name }}</td>
                        <td class="px-4 py-2">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-2 uppercase">{{ $order->payment_method }}</td>
                        <td class="px-4 py-2 text-right">&#8369;{{ number_format($order->total, 2) }}</td>
                        <td class="px-4 py-2">
                            @if (empty($next))
                                {{-- completed and cancelled orders cannot change any more --}}
                                <span class="capitalize">{{ $order->status }}</span>
                            @else
                                {{-- status dropdown, handled by AdminOrderController@updateStatus --}}
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="rounded border px-2 py-1" aria-label="Status of {{ $order->number() }}">
                                        <option value="{{ $order->status }}" selected disabled>{{ ucfirst($order->status) }}</option>
                                        @foreach ($next as $status)
                                            <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="rounded bg-gray-900 text-white px-3 py-1">Save</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endif
@endsection
