@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-xl font-bold">Customers</h3>
    <a href="{{ route('customers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-medium">+ Add Customer</a>
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="search" placeholder="Search by name..." value="{{ request('search') }}" class="border border-gray-300 rounded px-3 py-2 flex-1 min-w-[200px]">
    <button type="submit" class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm font-medium">Search</button>
</form>

<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
        <tr><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Email</th><th class="px-4 py-3 text-left">Phone</th><th class="px-4 py-3"></th></tr>
    </thead>
    <tbody class="divide-y">
        @forelse($customers as $customer)
        <tr>
            <td class="px-4 py-3">{{ $customer->name }}</td>
            <td class="px-4 py-3">{{ $customer->email ?: '—' }}</td>
            <td class="px-4 py-3">{{ $customer->phone ?: '—' }}</td>
            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                <a href="{{ route('customers.show', $customer) }}" class="inline-block px-3 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs">View</a>
                <a href="{{ route('customers.edit', $customer) }}" class="inline-block px-3 py-1 rounded border border-blue-500 text-blue-600 hover:bg-blue-50 text-xs">Edit</a>
                @if(auth()->user()->isAdmin())
                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Delete this customer?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1 rounded border border-red-500 text-red-600 hover:bg-red-50 text-xs">Delete</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No customers found.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection
