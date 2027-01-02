@extends('layouts.app')

@section('title', 'Edit Address')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Edit address</h1>
    <form method="POST" action="{{ route('addresses.update', $address) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('users::addresses._form')
        <div class="flex items-center gap-3 pt-2">
            <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Update address</button>
            <a href="{{ route('addresses.index') }}" class="text-sm underline text-gray-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
