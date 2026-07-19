@extends('layouts.app')

@section('title', $product->name)

@section('content')
<a href="{{ route('products.index') }}" class="text-sm text-ink/50 hover:text-ink">&larr; Back to products</a>

<div class="flex items-start justify-between mt-3 mb-6">
    <div>
        <h1 class="text-2xl font-semibold">{{ $product->name }}</h1>
        <p class="text-sm text-ink/50 mono mt-1">{{ $product->sku }} &middot; {{ $product->category->name }}</p>
    </div>
    <div class="flex gap-2">
        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
            <a href="{{ route('movements.create', $product) }}" class="bg-ink text-white text-sm px-4 py-2 rounded">Record stock movement</a>
        @endif
        @if(auth()->user()->isAdmin())
            <a href="{{ route('products.edit', $product) }}" class="border border-ink/20 text-sm px-4 py-2 rounded">Edit</a>
        @endif
    </div>
</div>

<div class="grid grid-cols-4 gap-4 mb-10">
    <div class="bg-white border border-ink/10 rounded-lg p-4">
        <p class="mono text-2xl {{ $product->isLowStock() ? 'text-rust' : '' }}">{{ $product->quantity }}</p>
        <p class="text-xs text-ink/50 mt-1">In stock</p>
    </div>
    <div class="bg-white border border-ink/10 rounded-lg p-4">
        <p class="mono text-2xl">{{ $product->low_stock_threshold }}</p>
        <p class="text-xs text-ink/50 mt-1">Low-stock threshold</p>
    </div>
    <div class="bg-white border border-ink/10 rounded-lg p-4 col-span-2">
        <p class="mono text-2xl">${{ number_format($product->price, 2) }}</p>
        <p class="text-xs text-ink/50 mt-1">Price</p>
    </div>
</div>

@if($product->description)
    <p class="text-sm text-ink/70 mb-10">{{ $product->description }}</p>
@endif

<h2 class="text-lg font-semibold mb-3">Movement history</h2>
<div class="bg-white border border-ink/10 rounded-lg divide-y divide-ink/10">
    @forelse($movements as $movement)
        <div class="px-5 py-3 flex items-center justify-between text-sm">
            <div>
                <span class="mono {{ $movement->type === 'in' ? 'text-moss' : 'text-rust' }} font-semibold">
                    {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                </span>
                <span class="text-ink/60 ml-2">{{ $movement->reason ?: 'No reason given' }}</span>
            </div>
            <div class="text-xs text-ink/50">
                {{ $movement->user->name }} &middot; {{ $movement->created_at->format('M j, Y g:ia') }}
            </div>
        </div>
    @empty
        <p class="px-5 py-4 text-sm text-ink/50">No stock movements recorded yet. Stock starts at 0 until a movement is added.</p>
    @endforelse
</div>
<div class="mt-4">{{ $movements->links() }}</div>

@if(auth()->user()->isAdmin())
    <form method="POST" action="{{ route('products.destroy', $product) }}" class="mt-10" onsubmit="return confirm('Delete this product? This cannot be undone.');">
        @csrf @method('DELETE')
        <button type="submit" class="text-sm text-rust">Delete product</button>
    </form>
@endif
@endsection
