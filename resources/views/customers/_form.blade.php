<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
    <input type="text" name="name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('name', $customer->name ?? '') }}" required>
    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
    <input type="email" name="email" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('email', $customer->email ?? '') }}">
    @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
    <input type="text" name="phone" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('phone') ? 'border-red-500' : 'border-gray-300' }}" value="{{ old('phone', $customer->phone ?? '') }}">
    @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
    <textarea name="address" rows="2" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $customer->address ?? '') }}</textarea>
</div>
