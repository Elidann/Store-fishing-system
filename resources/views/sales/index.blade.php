@extends('layouts.app')
@section('title', 'Sales')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-xl font-bold">Sales Records</h3>
    <a href="{{ route('sales.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-medium">+ Record New Sale</a>
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="search" placeholder="Search by customer..." value="{{ request('search') }}" class="border border-gray-300 rounded px-3 py-2 flex-1 min-w-[200px]">
    <button type="submit" class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm font-medium">Search</button>
</form>

<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
        <tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Customer</th><th class="px-4 py-3 text-left">Recorded By</th><th class="px-4 py-3 text-left">Total</th><th class="px-4 py-3"></th></tr>
    </thead>
    <tbody class="divide-y">
        @forelse($sales as $sale)
        <tr>
            <td class="px-4 py-3">{{ $sale->sale_date }}</td>
            <td class="px-4 py-3">{{ $sale->customer->name }}</td>
            <td class="px-4 py-3">{{ $sale->user->name ?? '—' }}</td>
            <td class="px-4 py-3">₱{{ number_format($sale->total_amount, 2) }}</td>
            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                <a href="{{ route('sales.show', $sale) }}" class="inline-block px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs">View</a>
                @if(auth()->user()->isAdmin())
                <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="inline" onsubmit="return confirm('Delete this sale? Stock will be restored.');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1 rounded border border-red-500 text-red-600 hover:bg-red-50 text-xs">Delete</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No sales recorded yet.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $sales->links() }}</div>
@endsection
