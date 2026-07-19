@extends('layouts.app')

@section('title', 'Manage users')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Manage users</h1>
    <a href="{{ route('users.create') }}" class="bg-ink text-white text-sm px-4 py-2 rounded">+ New user</a>
</div>

<div class="bg-white border border-ink/10 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-ink/5 text-left text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse($users as $user)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-ink/60">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-1 rounded bg-ink/5 mono">{{ $user->role }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('users.edit', $user) }}" class="text-brass text-xs font-medium mr-3">Edit</a>
                        @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user?');">
                                @csrf @method('DELETE')
                                <button class="text-rust text-xs font-medium">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-ink/50">No users yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
