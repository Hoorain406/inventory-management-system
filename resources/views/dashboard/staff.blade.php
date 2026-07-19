@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-semibold mb-1">Welcome back, {{ auth()->user()->name }}</h1>
<p class="text-sm text-ink/60 mb-8">Staff access - browse products and record stock movements.</p>

<div class="grid grid-cols-2 gap-4 mb-10">
    <div class="bg-white border border-ink/10 rounded-lg p-5">
        <p class="mono text-3xl">{{ $productCount }}</p>
        <p class="text-sm text-ink/60 mt-1">Products</p>
    </div>
    <div class="bg-white border border-ink/10 rounded-lg p-5">
        <p class="mono text-3xl {{ $lowStockCount > 0 ? 'text-rust' : '' }}">{{ $lowStockCount }}</p>
        <p class="text-sm text-ink/60 mt-1">Low stock</p>
    </div>
</div>

<a href="{{ route('products.index') }}" class="inline-block bg-ink text-white text-sm px-4 py-2 rounded mb-10">Browse products</a>

<h2 class="text-lg font-semibold mb-3">Your recent movements</h2>
<div class="bg-white border border-ink/10 rounded-lg divide-y divide-ink/10">
    @forelse($recentMovements as $movement)
        <div class="px-5 py-3 flex items-center justify-between text-sm">
            <span class="font-medium">{{ $movement->product->name }}</span>
            <span class="mono {{ $movement->type === 'in' ? 'text-moss' : 'text-rust' }}">
                {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
            </span>
        </div>
    @empty
        <p class="px-5 py-4 text-sm text-ink/50">You haven't recorded any stock movements yet.</p>
    @endforelse
</div>
@endsection
