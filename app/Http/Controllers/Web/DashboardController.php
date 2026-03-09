<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Determina i negozi visibili
        if ($user->hasRole('admin')) {
            $stores = Store::with('owner')->get();
        } elseif ($user->hasRole('shop_owner')) {
            $stores = $user->ownedStores;
        } else {
            $stores = $user->stores;
        }

        $today     = now()->toDateString();
        $storeId   = $request->store_id ?? $stores->first()?->id;
        $todaySales = [];

        if ($storeId) {
            $sales = Sale::where('store_id', $storeId)
                ->whereDate('created_at', $today)
                ->where('status', 'completed')
                ->get();

            $todaySales = [
                'count'        => $sales->count(),
                'revenue'      => $sales->sum('total'),
                'total_vat'    => $sales->sum('total_vat'),
                'cash'         => $sales->whereIn('payment_method', ['cash', 'mixed'])->sum('total'),
                'card'         => $sales->whereIn('payment_method', ['card', 'mixed'])->sum('total'),
            ];

            $activeSession = Store::find($storeId)
                ?->cashSessions()
                ->where('status', 'open')
                ->with('operator', 'register')
                ->latest()
                ->first();
        }

        return Inertia::render('Dashboard', [
            'stores'        => $stores,
            'currentStore'  => $storeId,
            'todaySales'    => $todaySales,
            'activeSession' => $activeSession ?? null,
        ]);
    }
}
