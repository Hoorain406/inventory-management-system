@extends('layouts.app')

@section('title', 'Admin dashboard')

@section('content')
<h1 class="text-2xl font-semibold mb-1">Admin dashboard</h1>
<p class="text-sm text-ink/60 mb-8">Full access - products, stock, users, and reports.</p>

<div class="grid grid-cols-3 gap-4 mb-10">
    <div class="bg-white border border-ink/10 rounded-lg p-5">
        <p class="mono text-3xl">{{ $productCount }}</p>
        <p class="text-sm text-ink/60 mt-1">Products</p>
    </div>
    <div class="bg-white border border-ink/10 rounded-lg p-5">
        <p class="mono text-3xl {{ $lowStockCount > 0 ? 'text-rust' : '' }}">{{ $lowStockCount }}</p>
        <p class="text-sm text-ink/60 mt-1">Low stock</p>
    </div>
    <div class="bg-white border border-ink/10 rounded-lg p-5">
        <p class="mono text-3xl">{{ $userCount }}</p>
        <p class="text-sm text-ink/60 mt-1">Users</p>
    </div>
</div>

<div class="flex gap-3 mb-10">
    <a href="{{ route('products.create') }}" class="bg-ink text-white text-sm px-4 py-2 rounded">+ New product</a>
    <a href="{{ route('categories.create') }}" class="border border-ink/20 text-sm px-4 py-2 rounded">+ New category</a>
    <a href="{{ route('reports.low-stock') }}" class="border border-ink/20 text-sm px-4 py-2 rounded">View low-stock report</a>
</div>

<h2 class="text-lg font-semibold mb-3">Recent stock movements</h2>
<div class="bg-white border border-ink/10 rounded-lg divide-y divide-ink/10">
    @forelse($recentMovements as $movement)
        <div class="px-5 py-3 flex items-center justify-between text-sm">
            <div>
                <span class="font-medium">{{ $movement->product->name }}</span>
                <span class="text-ink/50"> &middot; {{ $movement->user->name }}</span>
            </div>
            <span class="mono {{ $movement->type === 'in' ? 'text-moss' : 'text-rust' }}">
                {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
            </span>
        </div>
    @empty
        <p class="px-5 py-4 text-sm text-ink/50">No stock movements yet.</p>
    @endforelse
</div>
@endsection
