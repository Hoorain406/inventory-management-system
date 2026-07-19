@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Products</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('products.create') }}" class="bg-ink text-white text-sm px-4 py-2 rounded">+ New product</a>
    @endif
</div>

<form method="GET" class="flex gap-3 mb-6">
    <select name="category_id" onchange="this.form.submit()" class="rounded border border-ink/20 px-3 py-2 text-sm">
        <option value="">All categories</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <label class="flex items-center gap-2 text-sm border border-ink/20 rounded px-3">
        <input type="checkbox" name="low_stock" value="1" onchange="this.form.submit()" @checked(request('low_stock'))>
        Low stock only
    </label>
</form>

<div class="bg-white border border-ink/10 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-ink/5 text-left text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">SKU</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Price</th>
                <th class="px-4 py-3">Stock</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse($products as $product)
                <tr class="{{ $product->isLowStock() ? 'bg-rust/5' : '' }}">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('products.show', $product) }}" class="hover:text-brass">{{ $product->name }}</a>
                    </td>
                    <td class="px-4 py-3 mono text-xs text-ink/60">{{ $product->sku }}</td>
                    <td class="px-4 py-3 text-ink/70">{{ $product->category->name }}</td>
                    <td class="px-4 py-3 mono">${{ number_format($product->price, 2) }}</td>
                    <td class="px-4 py-3 mono {{ $product->isLowStock() ? 'text-rust font-semibold' : '' }}">{{ $product->quantity }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('products.show', $product) }}" class="text-brass text-xs font-medium">View →</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-ink/50">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $products->links() }}</div>
@endsection
