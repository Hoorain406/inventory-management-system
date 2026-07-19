@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-semibold mb-1">Welcome, {{ auth()->user()->name }}</h1>
<p class="text-sm text-ink/60 mb-8">You have view-only access to the product catalog.</p>

<a href="{{ route('products.index') }}" class="inline-block bg-ink text-white text-sm px-4 py-2 rounded mb-10">Browse all products</a>

<h2 class="text-lg font-semibold mb-3">Recently added</h2>
<div class="grid grid-cols-3 gap-4">
    @forelse($featuredProducts as $product)
        <a href="{{ route('products.show', $product) }}" class="bg-white border border-ink/10 rounded-lg p-4 hover:border-brass/50">
            <p class="font-medium text-sm">{{ $product->name }}</p>
            <p class="text-xs text-ink/50 mt-1">{{ $product->category->name }}</p>
            <p class="mono text-sm mt-3">${{ number_format($product->price, 2) }}</p>
        </a>
    @empty
        <p class="text-sm text-ink/50 col-span-3">No products in stock right now.</p>
    @endforelse
</div>
@endsection
