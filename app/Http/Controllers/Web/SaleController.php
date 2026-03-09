<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SaleController extends Controller
{
    public function index(Request $request): Response
    {
        $user    = $request->user();
        $storeId = $request->store_id;

        if ($user->hasRole('admin')) {
            $stores = Store::all();
        } elseif ($user->hasRole('shop_owner')) {
            $stores = $user->ownedStores;
        } else {
            $stores = $user->stores;
        }

        $storeId = $storeId ?? $stores->first()?->id;
        $sales   = [];

        if ($storeId) {
            $sales = Sale::where('store_id', $storeId)
                ->with('operator', 'customer')
                ->when($request->status, fn ($q, $s) => $q->where('status', $s))
                ->when($request->date,   fn ($q, $d) => $q->whereDate('created_at', $d))
                ->orderByDesc('created_at')
                ->paginate(30)
                ->withQueryString();
        }

        return Inertia::render('Sales/Index', [
            'stores'       => $stores,
            'currentStore' => $storeId,
            'sales'        => $sales,
            'filters'      => $request->only('status', 'date'),
        ]);
    }

    public function show(Sale $sale): Response
    {
        return Inertia::render('Sales/Show', [
            'sale' => $sale->load('operator', 'customer', 'items.product', 'payments', 'fiscalReceipt'),
        ]);
    }
}
