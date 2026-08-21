@extends('layouts.app')
@section('title', 'Sale Details')

@section('content')
<h3 class="text-xl font-bold mb-4">Sale #{{ $sale->id }}</h3>
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <dl class="grid grid-cols-3 gap-y-3 text-sm">
        <dt class="text-gray-500">Customer</dt><dd class="col-span-2">{{ $sale->customer->name }}</dd>
        <dt class="text-gray-500">Date</dt><dd class="col-span-2">{{ $sale->sale_date }}</dd>
        <dt class="text-gray-500">Recorded By</dt><dd class="col-span-2">{{ $sale->user->name ?? '—' }}</dd>
        <dt class="text-gray-500">Total Amount</dt><dd class="col-span-2 font-semibold">₱{{ number_format($sale->total_amount, 2) }}</dd>
    </dl>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto mb-4">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
        <tr><th class="px-4 py-3 text-left">Product</th><th class="px-4 py-3 text-left">Quantity</th><th class="px-4 py-3 text-left">Unit Price</th><th class="px-4 py-3 text-left">Subtotal</th></tr>
    </thead>
    <tbody class="divide-y">
        @foreach($sale->items as $item)
        <tr>
            <td class="px-4 py-3">{{ $item->product->name ?? 'Deleted Product' }}</td>
            <td class="px-4 py-3">{{ $item->quantity }}</td>
            <td class="px-4 py-3">₱{{ number_format($item->price, 2) }}</td>
            <td class="px-4 py-3">₱{{ number_format($item->subtotal, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
<a href="{{ route('sales.index') }}" class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 font-medium">Back</a>
@endsection
