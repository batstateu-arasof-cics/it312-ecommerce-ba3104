@extends('layouts.app')
@section('title', 'Order Tracking')
@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-5">Order Tracking</h1>
    <div class="bg-white rounded-xl border shadow-sm p-6">
        <p class="text-sm text-gray-500">Order number</p><h2 class="text-lg font-semibold mb-4">{{ $order->number() }}</h2>
        <div class="border-t py-4 space-y-3">
            <p><strong>Status:</strong> <span class="inline-block rounded-full bg-blue-100 text-blue-800 px-3 py-1 text-sm capitalize">{{ $shipment->status }}</span></p>
            <p><strong>Courier:</strong> {{ $shipment->courier ?: 'Not assigned yet' }}</p>
            <p><strong>Tracking number:</strong> {{ $shipment->tracking_number ?: 'Not available yet' }}</p>
            @if($shipment->shipped_at)<p><strong>Shipped at:</strong> {{ $shipment->shipped_at->format('M d, Y h:i A') }}</p>@endif
            @if($shipment->delivered_at)<p><strong>Delivered at:</strong> {{ $shipment->delivered_at->format('M d, Y h:i A') }}</p>@endif
        </div>
        <a href="{{ route('orders.index') }}" class="inline-block mt-3 rounded-lg border px-4 py-2 hover:bg-gray-50">Back to orders</a>
    </div>
</div>
@endsection
