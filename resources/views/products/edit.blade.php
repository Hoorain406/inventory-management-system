@extends('layouts.app')

@section('title', 'Edit product')

@section('content')
<h1 class="text-2xl font-semibold mb-1">Edit {{ $product->name }}</h1>
<p class="text-sm text-ink/60 mb-6">
    Current stock: <span class="mono font-semibold">{{ $product->quantity }}</span>
    &mdash; to change stock, <a href="{{ route('movements.create', $product) }}" class="text-brass">record a movement</a> instead.
</p>

<form method="POST" action="{{ route('products.update', $product) }}" class="bg-white border border-ink/10 rounded-lg p-6 space-y-4 max-w-lg">
    @csrf @method('PUT')

    <div>
        <label class="block text-sm font-medium mb-1">Name</label>
        <input name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">SKU</label>
        <input name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm mono">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Category</label>
        <select name="category_id" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full rounded border border-ink/20 px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Price</label>
            <input name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Low-stock threshold</label>
            <input name="low_stock_threshold" type="number" min="0" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
        </div>
    </div>

    <button type="submit" class="bg-ink text-white text-sm px-4 py-2 rounded">Save changes</button>
</form>
@endsection
