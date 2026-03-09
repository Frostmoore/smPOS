<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->daily($request);
    }

    public function daily(Request $request): Response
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
        $date    = $request->date ?? now()->toDateString();
        $data    = [];

        if ($storeId) {
            $sales = Sale::where('store_id', $storeId)
                ->whereDate('created_at', $date)
                ->where('status', 'completed')
                ->get();

            $data = [
                'count'     => $sales->count(),
                'revenue'   => $sales->sum('total'),
                'total_vat' => $sales->sum('total_vat'),
                'cash'      => $sales->whereIn('payment_method', ['cash', 'mixed'])->sum('total'),
                'card'      => $sales->whereIn('payment_method', ['card', 'mixed'])->sum('total'),
            ];
        }

        return Inertia::render('Reports/Daily', [
            'stores'       => $stores,
            'currentStore' => $storeId,
            'date'         => $date,
            'data'         => $data,
        ]);
    }

    public function monthly(Request $request): Response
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
        $year    = $request->year  ?? now()->year;
        $month   = $request->month ?? now()->month;
        $daily   = [];

        if ($storeId) {
            $daily = Sale::where('store_id', $storeId)
                ->where('status', 'completed')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as revenue')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        }

        return Inertia::render('Reports/Monthly', [
            'stores'       => $stores,
            'currentStore' => $storeId,
            'year'         => $year,
            'month'        => $month,
            'daily'        => $daily,
        ]);
    }
}
