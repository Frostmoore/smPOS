<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Store $store): JsonResponse
    {
        $categories = $store->categories()
            ->with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        return response()->json($categories);
    }

    public function store(Request $request, Store $store): JsonResponse
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'parent_id'  => 'nullable|exists:categories,id',
            'color'      => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
        ]);

        $category = $store->categories()->create($data);
        return response()->json($category, 201);
    }

    public function show(Category $category): JsonResponse
    {
        return response()->json($category->load('children', 'parent'));
    }

    public function update(Request $request, Category $category): JsonResponse
    {
        $data = $request->validate([
            'name'       => 'sometimes|string|max:255',
            'parent_id'  => 'nullable|exists:categories,id',
            'color'      => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
            'active'     => 'sometimes|boolean',
        ]);

        $category->update($data);
        return response()->json($category);
    }

    public function destroy(Category $category): JsonResponse
    {
        $category->delete();
        return response()->json(null, 204);
    }
}
