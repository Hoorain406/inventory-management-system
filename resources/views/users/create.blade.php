@extends('layouts.app')

@section('title', 'New user')

@section('content')
<h1 class="text-2xl font-semibold mb-6">New user</h1>

<form method="POST" action="{{ route('users.store') }}" class="bg-white border border-ink/10 rounded-lg p-6 space-y-4 max-w-lg">
    @csrf
    <div>
        <label class="block text-sm font-medium mb-1">Full name</label>
        <input name="name" value="{{ old('name') }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Role</label>
        <select name="role" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
            <option value="customer" @selected(old('role') == 'customer')>Customer</option>
            <option value="staff" @selected(old('role') == 'staff')>Staff</option>
            <option value="admin" @selected(old('role') == 'admin')>Admin</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input name="password" type="password" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
        <p class="text-xs text-ink/50 mt-1">At least 8 characters, with upper &amp; lower case, a number, and a symbol.</p>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Confirm password</label>
        <input name="password_confirmation" type="password" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>
    <button type="submit" class="bg-ink text-white text-sm px-4 py-2 rounded">Create user</button>
</form>
@endsection
