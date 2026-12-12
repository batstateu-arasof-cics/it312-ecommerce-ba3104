@extends('layouts.app')

@section('title', 'Address Book')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Address Book</h1>
            <a href="{{ route('account.edit') }}" class="text-sm text-gray-600 underline">Back to profile</a>
        </div>
        <a href="{{ route('addresses.create') }}" class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Add address</a>
    </div>

    @if ($addresses->isEmpty())
        <div class="bg-white rounded shadow p-6 text-center text-gray-600">
            <p class="mb-3">You have no saved addresses yet.</p>
            <a href="{{ route('addresses.create') }}" class="underline text-gray-900">Add your first shipping address</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($addresses as $address)
                <div class="bg-white rounded shadow p-5 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold">{{ $address->recipient }}</span>
                            <span class="text-sm text-gray-500">· {{ $address->phone }}</span>
                            @if ($address->is_default)
                                <span class="text-xs bg-gray-900 text-white rounded px-2 py-0.5">Default</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-700 mt-1">{{ $address->fullAddress() }}</p>
                        @if ($address->region)
                            <p class="text-xs text-gray-500 mt-0.5">{{ $address->region }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 text-sm shrink-0">
                        @if (! $address->is_default)
                            <form method="POST" action="{{ route('addresses.default', $address) }}">
                                @csrf
                                <button class="underline text-gray-700">Set default</button>
                            </form>
                        @endif
                        <a href="{{ route('addresses.edit', $address) }}" class="underline">Edit</a>
                        <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('Delete this address?');">
                            @csrf
                            @method('DELETE')
                            <button class="underline text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
