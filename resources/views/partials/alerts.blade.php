@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-300 flex justify-between items-center">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="font-bold leading-none">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-300 flex justify-between items-center">
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" class="font-bold leading-none">&times;</button>
    </div>
@endif

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-300">
        <strong class="block mb-1">Please fix the following errors:</strong>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
