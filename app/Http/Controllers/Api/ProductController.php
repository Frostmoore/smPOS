<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request, Store $store): JsonResponse
    {
        $products = $store->products()
            ->with('category')
            ->when($request->search,      fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('sku', 'like', "%{$s}%"))
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->active !== null, fn ($q) => $q->where('active', $request->boolean('active')))
            ->orderBy('name')
            ->paginate($request->per_page ?? 50);

        return response()->json($products);
    }

    public function store(Request $request, Store $store): JsonResponse
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'sku'             => 'nullable|string|max:100',
            'barcode'         => 'nullable|string|max:100',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:categories,id',
            'purchase_price'  => 'required|numeric|min:0',
            'sale_price'      => 'required|numeric|min:0',
            'vat_rate'        => 'required|in:0,4,5,10,22',
            'unit'            => 'nullable|string|max:30',
            'stock_quantity'  => 'nullable|integer',
            'track_stock'     => 'boolean',
            'min_stock_alert' => 'nullable|integer',
            'image'           => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store("stores/{$store->id}/products", 'public');
        }

        $product = $store->products()->create($data);
        return response()->json($product->load('category'), 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product->load('category', 'store'));
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'name'            => 'sometimes|string|max:255',
            'sku'             => 'nullable|string|max:100',
            'barcode'         => 'nullable|string|max:100',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:categories,id',
            'purchase_price'  => 'sometimes|numeric|min:0',
            'sale_price'      => 'sometimes|numeric|min:0',
            'vat_rate'        => 'sometimes|in:0,4,5,10,22',
            'unit'            => 'nullable|string|max:30',
            'stock_quantity'  => 'nullable|integer',
            'track_stock'     => 'sometimes|boolean',
            'min_stock_alert' => 'nullable|integer',
            'active'          => 'sometimes|boolean',
            'image'           => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store("stores/{$product->store_id}/products", 'public');
        }

        $product->update($data);
        return response()->json($product->load('category'));
    }

    public function destroy(Product $product): JsonResponse
    {
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return response()->json(null, 204);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q'        => 'required|string|min:1',
            'store_id' => 'required|exists:stores,id',
        ]);

        $products = Product::where('store_id', $request->store_id)
            ->where('active', true)
            ->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->q}%")
                  ->orWhere('sku', 'like', "%{$request->q}%")
                  ->orWhere('barcode', 'like', "%{$request->q}%");
            })
            ->with('category')
            ->limit(20)
            ->get();

        return response()->json($products);
    }

    public function findByBarcode(string $barcode): JsonResponse
    {
        $product = Product::where('barcode', $barcode)->where('active', true)->with('category')->first();

        if (!$product) {
            return response()->json(['message' => 'Prodotto non trovato.'], 404);
        }

        return response()->json($product);
    }
}
