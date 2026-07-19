@extends('layouts.app')

@section('title', 'Low-stock report')

@section('content')
<h1 class="text-2xl font-semibold mb-1">Low-stock report</h1>
<p class="text-sm text-ink/60 mb-6">Products at or below their low-stock threshold.</p>

<div class="bg-white border border-ink/10 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-ink/5 text-left text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Product</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">In stock</th>
                <th class="px-4 py-3">Threshold</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse($products as $product)
                <tr class="bg-rust/5">
                    <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                    <td class="px-4 py-3 text-ink/60">{{ $product->category->name }}</td>
                    <td class="px-4 py-3 mono text-rust font-semibold">{{ $product->quantity }}</td>
                    <td class="px-4 py-3 mono">{{ $product->low_stock_threshold }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('movements.create', $product) }}" class="text-brass text-xs font-medium">Restock →</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-ink/50">Nothing is low on stock right now.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
