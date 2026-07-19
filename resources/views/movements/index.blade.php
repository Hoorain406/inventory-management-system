@extends('layouts.app')

@section('title', 'Stock movements')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Stock movements</h1>

<div class="bg-white border border-ink/10 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-ink/5 text-left text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Product</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Qty</th>
                <th class="px-4 py-3">Reason</th>
                <th class="px-4 py-3">By</th>
                <th class="px-4 py-3">When</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @forelse($movements as $movement)
                <tr>
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('products.show', $movement->product) }}" class="hover:text-brass">{{ $movement->product->name }}</a>
                    </td>
                    <td class="px-4 py-3">
                        <span class="mono {{ $movement->type === 'in' ? 'text-moss' : 'text-rust' }} font-semibold">{{ strtoupper($movement->type) }}</span>
                    </td>
                    <td class="px-4 py-3 mono">{{ $movement->quantity }}</td>
                    <td class="px-4 py-3 text-ink/60">{{ $movement->reason ?: '—' }}</td>
                    <td class="px-4 py-3 text-ink/60">{{ $movement->user->name }}</td>
                    <td class="px-4 py-3 text-ink/50 text-xs">{{ $movement->created_at->format('M j, Y g:ia') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-ink/50">No stock movements recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $movements->links() }}</div>
@endsection
