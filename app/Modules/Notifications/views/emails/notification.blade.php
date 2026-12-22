<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ config('app.name') }}</title></head>
<body style="margin:0;padding:24px;background:#f4f6f8;font-family:Arial,sans-serif;color:#202938;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;background:#fff;border-radius:10px;padding:32px;">
<tr><td><h2 style="margin-top:0;color:#172554;">{{ config('app.name') }}</h2>
@switch($template)
@case('order_placed')
<h1>Thank you for your order!</h1><p>We received order <strong>{{ $data['order_number'] ?? '—' }}</strong>.</p>
@if(!empty($data['items']))<table width="100%" cellspacing="0" cellpadding="8" style="border-collapse:collapse;"><thead><tr><th align="left">Item</th><th align="right">Qty</th><th align="right">Price</th></tr></thead><tbody>@foreach($data['items'] as $item)<tr><td>{{ $item['name'] }}</td><td align="right">{{ $item['quantity'] }}</td><td align="right">₱{{ number_format($item['line_total'] ?? 0, 2) }}</td></tr>@endforeach</tbody></table>@endif
<p><strong>Order total: ₱{{ number_format($data['total'] ?? 0, 2) }}</strong></p>
@break
@case('payment_confirmed')
<h1>Payment confirmed</h1><p>Your payment for order <strong>{{ $data['order_number'] ?? '—' }}</strong> has been confirmed.</p><p>Amount: <strong>₱{{ number_format($data['amount'] ?? 0, 2) }}</strong></p><p>Method: {{ $data['payment_method'] ?? '—' }}</p>@if(!empty($data['reference']))<p>Reference: {{ $data['reference'] }}</p>@endif
@break
@case('order_cancelled')
<h1>Order cancelled</h1><p>Order <strong>{{ $data['order_number'] ?? '—' }}</strong> has been cancelled.</p><p>Order total: ₱{{ number_format($data['total'] ?? 0, 2) }}</p>
@break
@case('order_shipped')
<h1>Your order is on its way!</h1><p>Order <strong>{{ $data['order_number'] ?? '—' }}</strong> has been shipped.</p><p>Courier: {{ $data['courier'] ?? '—' }}</p><p>Tracking number: <strong>{{ $data['tracking_number'] ?? '—' }}</strong></p>
@break
@case('stock_low')
<h1>Low stock alert</h1><p><strong>{{ $data['product_name'] ?? 'A product' }}</strong> has low inventory.</p><p>Remaining stock: <strong>{{ $data['stock'] ?? '—' }}</strong></p>
@break
@default
<h1>Account update</h1><p>You have a new update from {{ config('app.name') }}.</p>
@endswitch
<p style="margin-top:32px;color:#64748b;font-size:13px;">This is an automated message. Please do not reply to this email.</p>
</td></tr></table></td></tr></table>
</body></html>
