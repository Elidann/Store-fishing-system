@extends('layouts.app')
@section('title', 'Overview')

@section('content')
<h3 class="text-xl font-bold mb-4"> Overview</h3>
<div class="bg-white rounded-lg shadow p-6">
    <p class="text-gray-600 mb-4">Admin only page</p>
    <ul class="divide-y border rounded">
        <li class="px-4 py-3 flex justify-between"><span>Total Users</span><span class="font-semibold">{{ $stats['users'] }}</span></li>
        <li class="px-4 py-3 flex justify-between"><span>Admin Accounts</span><span class="font-semibold">{{ $stats['admins'] }}</span></li>
        <li class="px-4 py-3 flex justify-between"><span>Fishing Materials</span><span class="font-semibold">{{ $stats['products'] }}</span></li>
        <li class="px-4 py-3 flex justify-between"><span>Customers</span><span class="font-semibold">{{ $stats['customers'] }}</span></li>
        <li class="px-4 py-3 flex justify-between"><span>Sales Recorded</span><span class="font-semibold">{{ $stats['sales'] }}</span></li>
    </ul>
</div>
@endsection
