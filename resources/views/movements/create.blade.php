@extends('layouts.app')

@section('title', 'Record stock movement')

@section('content')
<a href="{{ route('products.show', $product) }}" class="text-sm text-ink/50 hover:text-ink">&larr; Back to {{ $product->name }}</a>

<h1 class="text-2xl font-semibold mt-3 mb-1">Record stock movement</h1>
<p class="text-sm text-ink/60 mb-6">{{ $product->name }} &middot; currently <span class="mono font-semibold">{{ $product->quantity }}</span> in stock</p>

<form method="POST" action="{{ route('movements.store', $product) }}" class="bg-white border border-ink/10 rounded-lg p-6 space-y-4 max-w-lg">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-2">Movement type</label>
        <div class="flex gap-4">
            <label class="flex items-center gap-2 text-sm">
                <input type="radio" name="type" value="in" checked required>
                Stock in (received)
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="radio" name="type" value="out" required>
                Stock out (removed)
            </label>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Quantity</label>
        <input name="quantity" type="number" min="1" value="{{ old('quantity') }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Reason (optional)</label>
        <input name="reason" value="{{ old('reason') }}" placeholder="e.g. Supplier delivery, damaged goods, customer order" class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>

    <button type="submit" class="bg-ink text-white text-sm px-4 py-2 rounded">Record movement</button>
</form>
@endsection
