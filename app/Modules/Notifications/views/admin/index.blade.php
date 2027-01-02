@extends('layouts.app')
@section('title', 'Notification Logs')
@section('content')
<div>
    <h1 class="text-2xl font-bold mb-5">Notification Logs</h1>
    @if(session('success'))<div class="mb-4 rounded-lg bg-green-100 text-green-800 p-3">{{ session('success') }}</div>@endif
    <form method="GET" class="flex flex-wrap gap-2 mb-4">
        <select class="border rounded-lg px-3 py-2" name="status"><option value="">All statuses</option><option value="sent" @selected(request('status') === 'sent')>Sent</option><option value="failed" @selected(request('status') === 'failed')>Failed</option></select>
        <select class="border rounded-lg px-3 py-2" name="template"><option value="">All templates</option>@foreach(['order_placed','payment_confirmed','order_cancelled','order_shipped','stock_low'] as $template)<option value="{{ $template }}" @selected(request('template') === $template)>{{ str_replace('_', ' ', ucfirst($template)) }}</option>@endforeach</select>
        <button class="rounded-lg bg-blue-700 text-white px-4 py-2">Filter</button>
    </form>
    <div class="overflow-x-auto bg-white rounded-xl border"><table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b"><tr><th class="p-3">Date</th><th class="p-3">Recipient</th><th class="p-3">Template</th><th class="p-3">Status</th><th class="p-3">Error</th><th class="p-3">Action</th></tr></thead><tbody>
        @forelse($logs as $log)<tr class="border-b last:border-0"><td class="p-3">{{ $log->created_at->format('M d, Y H:i') }}</td><td class="p-3">{{ $log->user?->email ?? 'Deleted user' }}</td><td class="p-3 capitalize">{{ str_replace('_', ' ', $log->template) }}</td><td class="p-3">{{ ucfirst($log->status) }}</td><td class="p-3 text-red-700">{{ $log->error }}</td><td class="p-3">@if($log->status === 'failed' && $log->user)<form method="POST" action="{{ route('admin.notifications.resend', $log) }}">@csrf<button class="rounded-lg border px-3 py-2 hover:bg-gray-50">Resend</button></form>@else — @endif</td></tr>
        @empty<tr><td colspan="6" class="text-center text-gray-500 p-6">No notification logs found.</td></tr>@endforelse
        </tbody></table></div><div class="mt-5">{{ $logs->links() }}</div>
</div>
@endsection
