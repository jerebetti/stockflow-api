<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller {
    public function index(Request $request): JsonResponse {
        return response()->json(
            $request->user()->categories()->withCount('products')->orderBy('name')->get()
        );
    }
    public function store(Request $request): JsonResponse {
        $data = $request->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string']);
        return response()->json($request->user()->categories()->create($data), 201);
    }
    public function update(Request $request, Category $category): JsonResponse {
        $this->authorize('update', $category);
        $data = $request->validate(['name' => 'sometimes|string|max:255', 'description' => 'nullable|string']);
        $category->update($data);
        return response()->json($category);
    }
    public function destroy(Category $category): JsonResponse {
        $this->authorize('delete', $category);
        $category->delete();
        return response()->json(null, 204);
    }
}
