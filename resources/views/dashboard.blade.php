@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h3 class="text-2xl font-bold mb-6">Welcome, {{ auth()->user()->name }}!</h3>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-blue-600 text-white rounded-lg p-5">
        <p class="text-sm opacity-80">Fishing Materials</p>
        <p class="text-3xl font-bold">{{ $totalProducts }}</p>
    </div>
    <div class="bg-green-600 text-white rounded-lg p-5">
        <p class="text-sm opacity-80">Customers</p>
        <p class="text-3xl font-bold">{{ $totalCustomers }}</p>
    </div>
    <div class="bg-cyan-600 text-white rounded-lg p-5">
        <p class="text-sm opacity-80">Total Sales</p>
        <p class="text-3xl font-bold">{{ $totalSales }}</p>
    </div>
    <div class="bg-yellow-500 text-white rounded-lg p-5">
        <p class="text-sm opacity-80">Total Revenue</p>
        <p class="text-3xl font-bold">₱{{ number_format($totalRevenue, 2) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="space-y-2">
        <a href="{{ route('products.create') }}" class="block text-center border border-blue-500 text-blue-600 rounded py-2 hover:bg-blue-50">+ Add Fishing Material</a>
        <a href="{{ route('customers.create') }}" class="block text-center border border-green-500 text-green-600 rounded py-2 hover:bg-green-50">+ Add Customer</a>
        <a href="{{ route('sales.create') }}" class="block text-center border border-cyan-500 text-cyan-600 rounded py-2 hover:bg-cyan-50">+ Record New Sale</a>
    </div>
    <div class="bg-white rounded-lg shadow">
        <div class="px-4 py-3 border-b font-semibold">Low Stock Alert (5 or below)</div>
        <ul class="divide-y">
            @forelse($lowStockProducts as $product)
                <li class="px-4 py-2 flex justify-between items-center">
                    <span>{{ $product->name }}</span>
                    <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">{{ $product->quantity }} left</span>
                </li>
            @empty
                <li class="px-4 py-2 text-gray-500">All stock levels are healthy.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-4 py-3 border-b font-semibold">Recent Sales</div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr><th class="px-4 py-2 text-left">Date</th><th class="px-4 py-2 text-left">Customer</th><th class="px-4 py-2 text-left">Total</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse($recentSales as $sale)
                <tr>
                    <td class="px-4 py-2">{{ $sale->sale_date }}</td>
                    <td class="px-4 py-2">{{ $sale->customer->name }}</td>
                    <td class="px-4 py-2">₱{{ number_format($sale->total_amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-2 text-gray-500">No sales recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
