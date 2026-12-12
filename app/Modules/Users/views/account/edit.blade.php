@extends('layouts.app')

@section('title', 'My Account')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">My Account</h1>
            <p class="text-sm text-gray-500">Role: <span class="font-medium capitalize">{{ $user->role }}</span></p>
        </div>
        <a href="{{ route('addresses.index') }}" class="border rounded px-4 py-2 text-sm bg-white hover:bg-gray-50">Address Book</a>
    </div>

    <section class="bg-white rounded shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Profile information</h2>
        <form method="POST" action="{{ route('account.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border rounded px-3 py-2">
            </div>
            <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Save changes</button>
        </form>
    </section>

    <section class="bg-white rounded shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Change password</h2>
        <form method="POST" action="{{ route('account.password') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm mb-1">Current password</label>
                <input type="password" name="current_password" required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm mb-1">New password</label>
                <input type="password" name="password" required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm mb-1">Confirm new password</label>
                <input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2">
            </div>
            <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Update password</button>
        </form>
    </section>
</div>
@endsection
