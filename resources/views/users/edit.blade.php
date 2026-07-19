@extends('layouts.app')

@section('title', 'Edit user')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Edit {{ $user->name }}</h1>

<form method="POST" action="{{ route('users.update', $user) }}" class="bg-white border border-ink/10 rounded-lg p-6 space-y-4 max-w-lg">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-medium mb-1">Full name</label>
        <input name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input value="{{ $user->email }}" disabled class="w-full rounded border border-ink/20 px-3 py-2 text-sm bg-ink/5 text-ink/50">
        <p class="text-xs text-ink/50 mt-1">Email can't be changed here.</p>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Role</label>
        <select name="role" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
            <option value="customer" @selected(old('role', $user->role) == 'customer')>Customer</option>
            <option value="staff" @selected(old('role', $user->role) == 'staff')>Staff</option>
            <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
        </select>
    </div>
    <button type="submit" class="bg-ink text-white text-sm px-4 py-2 rounded">Save changes</button>
</form>
@endsection
