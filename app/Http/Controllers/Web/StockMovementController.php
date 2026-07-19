<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', StockMovement::class);

        $movements = StockMovement::with(['product', 'user'])->latest()->paginate(20);

        return view('movements.index', compact('movements'));
    }

    public function create(Product $product)
    {
        $this->authorize('recordStock', $product);

        return view('movements.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $this->authorize('recordStock', $product);

        $validated = $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['type'] === 'out' && $validated['quantity'] > $product->quantity) {
            return back()->withErrors([
                'quantity' => 'Cannot remove more stock than is currently available (' . $product->quantity . ' in stock).',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $product, $request) {
            $product->stockMovements()->create([
                'user_id' => $request->user()->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'reason' => $validated['reason'] ?? null,
            ]);

            $product->quantity = $validated['type'] === 'in'
                ? $product->quantity + $validated['quantity']
                : $product->quantity - $validated['quantity'];
            $product->save();
        });

        return redirect()->route('products.show', $product)->with('status', 'Stock movement recorded.');
    }
}
