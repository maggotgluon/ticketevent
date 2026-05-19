@extends('layouts.admin')
@section('title', 'Users')
@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">User Management</h1>
    <table class="w-full border-collapse text-sm">
        <thead>
            <tr class="bg-gray-50 text-left">
                <th class="p-3 border">Name</th>
                <th class="p-3 border">Email</th>
                <th class="p-3 border">Role</th>
                <th class="p-3 border">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="p-3 border">{{ $user->name }}</td>
                <td class="p-3 border">{{ $user->email }}</td>
                <td class="p-3 border">
                    <span class="px-2 py-1 rounded {{ $user->is_admin ? 'bg-green-100 text-green-700' : 'bg-gray-100' }}">
                        {{ $user->is_admin ? 'Admin' : 'User' }}
                    </span>
                </td>
                <td class="p-3 border">
                    @if($user->id !== auth()->id())
                        <form action="{{ route($user->is_admin ? 'admin.users.demote' : 'admin.users.promote', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="{{ $user->is_admin ? 'bg-red-600' : 'bg-blue-600' }} text-white px-3 py-1 rounded text-xs">
                                {{ $user->is_admin ? 'Demote to User' : 'Promote to Admin' }}
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
