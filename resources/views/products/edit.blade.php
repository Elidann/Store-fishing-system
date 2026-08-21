@extends('layouts.app')
@section('title', 'Edit Fishing Material')

@section('content')
<h3 class="text-xl font-bold mb-4">Edit Fishing Material</h3>
<div class="bg-white rounded-lg shadow p-6">
    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf @method('PUT')
        @include('products._form')
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium">Update</button>
        <a href="{{ route('products.index') }}" class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 font-medium">Cancel</a>
    </form>
</div>
@endsection
