@extends('layouts.app')
@section('title', $product->name)

@section('content')
<h3 class="text-xl font-bold mb-4">{{ $product->name }}</h3>
<div class="bg-white rounded-lg shadow p-6">
    <dl class="grid grid-cols-3 gap-y-3 text-sm mb-4">
        <dt class="text-gray-500">Category</dt><dd class="col-span-2">{{ $product->category }}</dd>
        <dt class="text-gray-500">Description</dt><dd class="col-span-2">{{ $product->description ?: '—' }}</dd>
        <dt class="text-gray-500">Price</dt><dd class="col-span-2">₱{{ number_format($product->price, 2) }}</dd>
        <dt class="text-gray-500">Stock</dt><dd class="col-span-2">{{ $product->quantity }} {{ $product->unit }}</dd>
        <dt class="text-gray-500">Added On</dt><dd class="col-span-2">{{ $product->created_at->format('M d, Y') }}</dd>
    </dl>
    <a href="{{ route('products.edit', $product) }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium">Edit</a>
    <a href="{{ route('products.index') }}" class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 font-medium">Back</a>
</div>
@endsection
