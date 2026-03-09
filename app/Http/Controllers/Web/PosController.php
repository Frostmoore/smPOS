<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CashRegister;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PosController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $stores = Store::where('active', true)->get();
        } elseif ($user->hasRole('shop_owner')) {
            $stores = $user->ownedStores()->where('active', true)->get();
        } else {
            $stores = $user->stores()->where('active', true)->get();
        }

        $storeId = $request->store_id ?? $stores->first()?->id;
        $store   = $storeId ? Store::find($storeId) : null;

        $products   = [];
        $categories = [];
        $registers  = [];
        $activeSession = null;

        if ($store) {
            $products = $store->products()
                ->where('active', true)
                ->with('category')
                ->orderBy('name')
                ->get()
                ->map(fn ($p) => [
                    'id'         => $p->id,
                    'name'       => $p->name,
                    'sku'        => $p->sku,
                    'barcode'    => $p->barcode,
                    'sale_price' => $p->sale_price,
                    'vat_rate'   => $p->vat_rate,
                    'unit'       => $p->unit,
                    'image'      => $p->image,
                    'category'   => $p->category ? ['id' => $p->category->id, 'name' => $p->category->name, 'color' => $p->category->color] : null,
                ]);

            $categories = $store->categories()
                ->where('active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->get(['id', 'name', 'color']);

            $registers = $store->cashRegisters()
                ->where('active', true)
                ->get(['id', 'name', 'location']);

            $activeSession = $store->cashSessions()
                ->where('status', 'open')
                ->with('operator', 'register')
                ->latest()
                ->first();
        }

        return Inertia::render('Pos/Index', [
            'stores'        => $stores,
            'currentStore'  => $store,
            'products'      => $products,
            'categories'    => $categories,
            'registers'     => $registers,
            'activeSession' => $activeSession,
        ]);
    }
}
