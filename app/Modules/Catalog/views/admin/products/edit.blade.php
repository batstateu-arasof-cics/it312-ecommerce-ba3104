@extends('layouts.app')

@section('title', 'Admin · Edit '.$product->name)

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Product: {{ $product->name }}</h1>

@if ($errors->any())
    <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.products.update', $product) }}" class="bg-white rounded shadow p-6 max-w-2xl">
    @csrf
    @method('PUT')
    @include('catalog::admin.products._form')
    <div class="mt-6 flex gap-3">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Update Product</button>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border rounded text-sm hover:bg-gray-50">Cancel</a>
    </div>
</form>
@endsection
