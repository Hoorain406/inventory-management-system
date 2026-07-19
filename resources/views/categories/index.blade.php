@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Categories</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('categories.create') }}" class="bg-ink text-white text-sm px-4 py-2 rounded">+ New category</a>
    @endif
</div>

<div class="bg-white border border-ink/10 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-ink/5 text-left text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Products</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse($categories as $category)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                    <td class="px-4 py-3 text-ink/60">{{ $category->products_count }}</td>
                    <td class="px-4 py-3 text-right">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('categories.edit', $category) }}" class="text-brass text-xs font-medium mr-3">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this category?');">
                                @csrf @method('DELETE')
                                <button class="text-rust text-xs font-medium">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-6 text-center text-ink/50">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $categories->links() }}</div>
@endsection
