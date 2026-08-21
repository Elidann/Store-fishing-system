@extends('layouts.app')
@section('title', 'Record New Sale')

@section('content')
<h3 class="text-xl font-bold mb-4">Record New Sale</h3>
<div class="bg-white rounded-lg shadow p-6">
    <form method="POST" action="{{ route('sales.store') }}">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                <select name="customer_id" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('customer_id') ? 'border-red-500' : 'border-gray-300' }}" required>
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                    @endforeach
                </select>
                @error('customer_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sale Date</label>
                <input type="date" name="sale_date" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('sale_date') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('sale_date', date('Y-m-d')) }}" required>
                @error('sale_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <hr class="my-4 border-gray-200">
        <h5 class="text-lg font-semibold mb-3">Items</h5>

        <div class="overflow-x-auto mb-3">
        <table class="w-full text-sm" id="itemsTable">
            <thead class="text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-left py-2">Product</th>
                    <th class="text-left py-2 w-32">Quantity</th>
                    <th class="py-2 w-12"></th>
                </tr>
            </thead>
            <tbody id="itemsBody" class="divide-y">
                <tr>
                    <td class="py-2 pr-2">
                        <select name="products[0][product_id]" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option value="">-- Select Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} (₱{{ number_format($product->price, 2) }}, stock: {{ $product->quantity }})</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="py-2 pr-2">
                        <input type="number" name="products[0][quantity]" class="w-full border border-gray-300 rounded px-3 py-2" min="1" required>
                    </td>
                    <td class="py-2 text-center">
                        <button type="button" class="remove-row text-red-600 hover:text-red-800 font-bold text-lg leading-none">&times;</button>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>

        <button type="button" id="addRow" class="mb-4 px-3 py-1.5 rounded border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm">+ Add Item</button>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium">Save Sale</button>
            <a href="{{ route('sales.index') }}" class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 font-medium">Cancel</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Builds new product rows on the fly. Plain JavaScript, no extra libraries needed.
    let rowIndex = 1;
    const productOptions = `<option value="">-- Select Product --</option>{!! collect($products)->map(fn($p) => '<option value="'.$p->id.'">'.e($p->name).' (₱'.number_format($p->price, 2).', stock: '.$p->quantity.')</option>')->implode('') !!}`;

    document.getElementById('addRow').addEventListener('click', function () {
        const tbody = document.getElementById('itemsBody');
        const row = document.createElement('tr');
        row.className = 'border-t';
        row.innerHTML = `
            <td class="py-2 pr-2">
                <select name="products[${rowIndex}][product_id]" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    ${productOptions}
                </select>
            </td>
            <td class="py-2 pr-2">
                <input type="number" name="products[${rowIndex}][quantity]" class="w-full border border-gray-300 rounded px-3 py-2" min="1" required>
            </td>
            <td class="py-2 text-center">
                <button type="button" class="remove-row text-red-600 hover:text-red-800 font-bold text-lg leading-none">&times;</button>
            </td>
        `;
        tbody.appendChild(row);
        rowIndex++;
    });

    document.getElementById('itemsBody').addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            const rows = document.querySelectorAll('#itemsBody tr');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            }
        }
    });
</script>
@endsection
