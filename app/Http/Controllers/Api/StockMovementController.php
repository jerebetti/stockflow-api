<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockMovementController extends Controller {
    public function index(Request $request, Product $product): JsonResponse {
        $this->authorize('view', $product);
        return response()->json($product->movements()->with('user:id,name')->latest('created_at')->paginate(20));
    }
    public function store(Request $request, Product $product): JsonResponse {
        $this->authorize('update', $product);
        $data = $request->validate([
            'type'     => 'required|in:in,out,adjust',
            'quantity' => 'required|integer|min:1',
            'note'     => 'nullable|string|max:500',
        ]);
        $movement = $product->applyMovement($data['type'], $data['quantity'], $data['note'] ?? null, $request->user()->id);
        return response()->json([
            'movement'      => $movement,
            'current_stock' => $product->fresh()->stock,
            'is_low_stock'  => $product->fresh()->is_low_stock,
        ], 201);
    }
}
