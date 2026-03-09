<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $user  = $request->user();
        $storeId = $request->store_id;

        if ($user->hasRole('admin')) {
            $stores = Store::all();
        } elseif ($user->hasRole('shop_owner')) {
            $stores = $user->ownedStores;
        } else {
            $stores = $user->stores;
        }

        $storeId = $storeId ?? $stores->first()?->id;
        $store   = $storeId ? Store::find($storeId) : null;

        $products   = [];
        $categories = [];

        if ($store) {
            $products = $store->products()
                ->with('category')
                ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
                ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
                ->orderBy('name')
                ->paginate(30)
                ->withQueryString();

            $categories = $store->categories()->where('active', true)->orderBy('name')->get(['id', 'name', 'color']);
        }

        return Inertia::render('Products/Index', [
            'stores'        => $stores,
            'currentStore'  => $store,
            'products'      => $products,
            'categories'    => $categories,
            'filters'       => $request->only('search', 'category_id'),
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();
        if ($user->hasRole('admin')) {
            $stores = Store::all();
        } elseif ($user->hasRole('shop_owner')) {
            $stores = $user->ownedStores;
        } else {
            abort(403);
        }

        $storeId    = $request->store_id ?? $stores->first()?->id;
        $categories = $storeId ? Store::find($storeId)?->categories()->where('active', true)->get(['id', 'name']) : [];

        return Inertia::render('Products/Form', [
            'stores'     => $stores,
            'storeId'    => $storeId,
            'categories' => $categories,
            'product'    => null,
        ]);
    }

    public function store(Request $request)
    {
        if (!$request->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);

        $data = $request->validate([
            'store_id'        => 'required|exists:stores,id',
            'name'            => 'required|string|max:255',
            'sku'             => 'nullable|string|max:100',
            'barcode'         => 'nullable|string|max:100',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:categories,id',
            'purchase_price'  => 'required|numeric|min:0',
            'sale_price'      => 'required|numeric|min:0',
            'vat_rate'        => 'required|in:0,4,5,10,22',
            'unit'            => 'nullable|string|max:30',
            'track_stock'     => 'boolean',
            'stock_quantity'  => 'nullable|integer',
            'min_stock_alert' => 'nullable|integer',
            'image'           => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store("stores/{$data['store_id']}/products", 'public');
        }

        Product::create($data);

        return redirect()->route('products.index', ['store_id' => $data['store_id']])
            ->with('success', 'Prodotto creato.');
    }

    public function edit(Product $product): Response
    {
        $user = request()->user();
        if (!$user->hasAnyRole(['admin', 'shop_owner'])) abort(403);

        $categories = $product->store->categories()->where('active', true)->get(['id', 'name']);

        return Inertia::render('Products/Form', [
            'stores'     => [],
            'storeId'    => $product->store_id,
            'categories' => $categories,
            'product'    => $product->load('category'),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        if (!$request->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);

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
            'track_stock'     => 'boolean',
            'stock_quantity'  => 'nullable|integer',
            'min_stock_alert' => 'nullable|integer',
            'active'          => 'boolean',
            'image'           => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store("stores/{$product->store_id}/products", 'public');
        }

        $product->update($data);

        return redirect()->route('products.index', ['store_id' => $product->store_id])
            ->with('success', 'Prodotto aggiornato.');
    }

    public function destroy(Product $product)
    {
        if (!request()->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);

        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();

        return redirect()->route('products.index', ['store_id' => $product->store_id])
            ->with('success', 'Prodotto eliminato.');
    }
}
