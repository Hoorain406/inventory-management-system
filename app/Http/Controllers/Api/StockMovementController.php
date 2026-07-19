<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockMovementRequest;
use App\Http\Resources\StockMovementResource;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    // List movement history, optionally filtered by product
    public function index(Product $product = null)
    {
        $query = \App\Models\StockMovement::with(['product', 'user'])->latest();

        if ($product) {
            $query->where('product_id', $product->id);
        }

        return StockMovementResource::collection($query->paginate(20));
    }

    // Record a new stock movement (in or out) for a product
    public function store(StoreStockMovementRequest $request, Product $product)
    {
        $this->authorize('recordStock', $product);

        $validated = $request->validated();

        return DB::transaction(function () use ($validated, $product, $request) {
            if ($validated['type'] === 'out' && $validated['quantity'] > $product->quantity) {
                return response()->json([
                    'message' => 'Cannot remove more stock than is currently available.',
                ], 422);
            }

            $movement = $product->stockMovements()->create([
                'user_id' => $request->user()->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'reason' => $validated['reason'] ?? null,
            ]);

            $product->quantity = $validated['type'] === 'in'
                ? $product->quantity + $validated['quantity']
                : $product->quantity - $validated['quantity'];
            $product->save();

            return new StockMovementResource($movement->load(['product', 'user']));
        });
    }
}
