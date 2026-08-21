@extends('layouts.app')
@section('title', 'Manage Users')

@section('content')
<h3 class="text-xl font-bold mb-4">Manage Users</h3>
<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
        <tr><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Email</th><th class="px-4 py-3 text-left">Role</th><th class="px-4 py-3 text-left">Joined</th><th class="px-4 py-3"></th></tr>
    </thead>
    <tbody class="divide-y">
        @foreach($users as $user)
        <tr>
            <td class="px-4 py-3">{{ $user->name }}</td>
            <td class="px-4 py-3">{{ $user->email }}</td>
            <td class="px-4 py-3">
                <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="flex items-center gap-2">
                    @csrf @method('PATCH')
                    <select name="role" class="border border-gray-300 rounded px-2 py-1 text-sm" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @if($user->id !== auth()->id())
                    <button type="submit" class="px-3 py-1 rounded border border-blue-500 text-blue-600 hover:bg-blue-50 text-xs">Update</button>
                    @endif
                </form>
            </td>
            <td class="px-4 py-3">{{ $user->created_at->format('M d, Y') }}</td>
            <td class="px-4 py-3 text-right">
                @if($user->id !== auth()->id())
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1 rounded border border-red-500 text-red-600 hover:bg-red-50 text-xs">Delete</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
