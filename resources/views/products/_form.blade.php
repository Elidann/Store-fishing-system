<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
    <input type="text" name="name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('name', $product->name ?? '') }}" required>
    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
    <select name="category" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('category') ? 'border-red-500' : 'border-gray-300' }}" required>
        <option value="">-- Select Category --</option>
        @foreach($categories as $category)
            <option value="{{ $category }}" {{ old('category', $product->category ?? '') == $category ? 'selected' : '' }}>{{ $category }}</option>
        @endforeach
    </select>
    @error('category')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
    <textarea name="description" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₱)</label>
        <input type="number" step="0.01" min="0" name="price" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('price') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('price', $product->price ?? '') }}" required>
        @error('price')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity</label>
        <input type="number" min="0" name="quantity" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('quantity') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('quantity', $product->quantity ?? 0) }}" required>
        @error('quantity')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
        <input type="text" name="unit" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('unit') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('unit', $product->unit ?? 'pcs') }}" required>
        @error('unit')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
</div>
