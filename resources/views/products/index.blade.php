@extends('layouts.app')
@section('title', 'Fishing Materials')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-xl font-bold">Fishing Materials</h3>
    <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-medium">+ Add Material</a>
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="search" placeholder="Search by name..." value="{{ request('search') }}" class="border border-gray-300 rounded px-3 py-2 flex-1 min-w-[200px]">
    <select name="category" class="border border-gray-300 rounded px-3 py-2">
        <option value="">All Categories</option>
        @foreach($categories as $category)
            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm font-medium">Filter</button>
</form>

<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
        <tr>
            <th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Category</th><th class="px-4 py-3 text-left">Price</th><th class="px-4 py-3 text-left">Stock</th><th class="px-4 py-3 text-left">Unit</th><th class="px-4 py-3"></th>
        </tr>
    </thead>
    <tbody class="divide-y">
        @forelse($products as $product)
        <tr>
            <td class="px-4 py-3">{{ $product->name }}</td>
            <td class="px-4 py-3">{{ $product->category }}</td>
            <td class="px-4 py-3">₱{{ number_format($product->price, 2) }}</td>
            <td class="px-4 py-3">
                <span class="text-xs px-2 py-1 rounded {{ $product->quantity <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">{{ $product->quantity }}</span>
            </td>
            <td class="px-4 py-3">{{ $product->unit }}</td>
            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                <a href="{{ route('products.show', $product) }}" class="inline-block px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs">View</a>
                <a href="{{ route('products.edit', $product) }}" class="inline-block px-3 py-1 rounded border border-blue-500 text-blue-600 hover:bg-blue-50 text-xs">Edit</a>
                @if(auth()->user()->isAdmin())
                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete this item?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1 rounded border border-red-500 text-red-600 hover:bg-red-50 text-xs">Delete</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No fishing materials found.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
