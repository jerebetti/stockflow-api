<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $request): JsonResponse {
        $query = $request->user()->products()->with('category');
        if ($request->filled('search')) {
            $query->where(fn($q) => $q->where('name','like',"%{$request->search}%")->orWhere('sku','like',"%{$request->search}%"));
        }
        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
        if ($request->boolean('low_stock'))  $query->whereColumn('stock','<=','low_stock_alert');
        if ($request->filled('is_active'))   $query->where('is_active', $request->boolean('is_active'));
        return response()->json($query->orderBy('name')->paginate(20));
    }

    public function store(Request $request): JsonResponse {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'sku'             => 'required|string|unique:products,sku',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'low_stock_alert' => 'required|integer|min:0',
            'category_id'     => 'nullable|exists:categories,id',
            'is_active'       => 'boolean',
        ]);
        return response()->json($request->user()->products()->create($data)->load('category'), 201);
    }

    public function show(Request $request, Product $product): JsonResponse {
        $this->authorize('view', $product);
        return response()->json($product->load(['category', 'movements' => fn($q) => $q->latest()->limit(10)]));
    }

    public function update(Request $request, Product $product): JsonResponse {
        $this->authorize('update', $product);
        $data = $request->validate([
            'name'            => 'sometimes|string|max:255',
            'sku'             => "sometimes|string|unique:products,sku,{$product->id}",
            'description'     => 'nullable|string',
            'price'           => 'sometimes|numeric|min:0',
            'low_stock_alert' => 'sometimes|integer|min:0',
            'category_id'     => 'nullable|exists:categories,id',
            'is_active'       => 'boolean',
        ]);
        $product->update($data);
        return response()->json($product->load('category'));
    }

    public function destroy(Request $request, Product $product): JsonResponse {
        $this->authorize('delete', $product);
        $product->delete();
        return response()->json(null, 204);
    }

    public function lowStock(Request $request): JsonResponse {
        return response()->json(
            $request->user()->products()->with('category')
                ->whereColumn('stock','<=','low_stock_alert')->where('is_active',true)->orderBy('stock')->get()
        );
    }

    public function dashboard(Request $request): JsonResponse {
        $user = $request->user();
        return response()->json([
            'total_products'    => $user->products()->count(),
            'low_stock_count'   => $user->products()->whereColumn('stock','<=','low_stock_alert')->count(),
            'total_stock_value' => $user->products()->selectRaw('SUM(stock * price) as value')->value('value') ?? 0,
            'categories_count'  => $user->categories()->count(),
        ]);
    }
}
