@extends('layouts.app')
@section('title', 'Manage Shipments')
@section('content')
<div>
    <h1 class="text-2xl font-bold mb-5">Manage Shipments</h1>
    @if(session('success'))<div class="mb-4 rounded-lg bg-green-100 text-green-800 p-3">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="mb-4 rounded-lg bg-yellow-100 text-yellow-800 p-3">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="mb-4 rounded-lg bg-red-100 text-red-800 p-3"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="overflow-x-auto bg-white rounded-xl border"><table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b"><tr><th class="p-3">Order</th><th class="p-3">Customer</th><th class="p-3">Status</th><th class="p-3">Courier / Tracking</th><th class="p-3">Action</th></tr></thead>
        <tbody>@forelse($shipments as $shipment)
        <tr class="border-b last:border-0">
            <td class="p-3 font-medium">{{ $shipment->order?->number() ?? '—' }}</td>
            <td class="p-3">{{ $shipment->order?->user?->name ?? '—' }}<br><span class="text-gray-500">{{ $shipment->order?->user?->email }}</span></td>
            <td class="p-3"><span class="rounded-full px-3 py-1 text-xs {{ $shipment->status === 'delivered' ? 'bg-green-100 text-green-800' : ($shipment->status === 'shipped' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700') }}">{{ ucfirst($shipment->status) }}</span></td>
            <td class="p-3">@if($shipment->status === 'preparing')
                <form method="POST" action="{{ route('admin.shipments.ship', $shipment) }}" class="flex flex-col gap-2 min-w-48">@csrf @method('PATCH')
                    <input class="border rounded-lg px-3 py-2" name="courier" placeholder="Courier name" required maxlength="100">
                    <input class="border rounded-lg px-3 py-2" name="tracking_number" placeholder="Tracking number" required maxlength="120">
                    <button class="rounded-lg bg-blue-700 text-white px-3 py-2 hover:bg-blue-800" type="submit">Mark as shipped</button>
                </form>
            @else {{ $shipment->courier }}<br><span class="text-gray-500">{{ $shipment->tracking_number }}</span>@endif</td>
            <td class="p-3">@if($shipment->status === 'shipped')<form method="POST" action="{{ route('admin.shipments.deliver', $shipment) }}">@csrf @method('PATCH')<button class="rounded-lg border border-green-700 text-green-800 px-3 py-2 hover:bg-green-50" type="submit">Mark delivered</button></form>@else — @endif</td>
        </tr>
        @empty<tr><td colspan="5" class="text-center text-gray-500 p-6">No shipments found.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-5">{{ $shipments->links() }}</div>
</div>
@endsection
