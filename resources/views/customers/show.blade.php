@extends('layouts.app')
@section('title', $customer->name)

@section('content')
<h3 class="text-xl font-bold mb-4">{{ $customer->name }}</h3>
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <dl class="grid grid-cols-3 gap-y-3 text-sm mb-4">
        <dt class="text-gray-500">Email</dt><dd class="col-span-2">{{ $customer->email ?: '—' }}</dd>
        <dt class="text-gray-500">Phone</dt><dd class="col-span-2">{{ $customer->phone ?: '—' }}</dd>
        <dt class="text-gray-500">Address</dt><dd class="col-span-2">{{ $customer->address ?: '—' }}</dd>
    </dl>
    <a href="{{ route('customers.edit', $customer) }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium">Edit</a>
    <a href="{{ route('customers.index') }}" class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 font-medium">Back</a>
</div>

<h5 class="text-lg font-semibold mb-2">Purchase History</h5>
<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
        <tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Total</th><th class="px-4 py-3"></th></tr>
    </thead>
    <tbody class="divide-y">
        @forelse($customer->sales as $sale)
        <tr>
            <td class="px-4 py-3">{{ $sale->sale_date }}</td>
            <td class="px-4 py-3">₱{{ number_format($sale->total_amount, 2) }}</td>
            <td class="px-4 py-3"><a href="{{ route('sales.show', $sale) }}" class="inline-block px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs">View</a></td>
        </tr>
        @empty
        <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">No purchases yet.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
