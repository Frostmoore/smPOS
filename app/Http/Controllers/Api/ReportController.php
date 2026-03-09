<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function daily(Request $request, Store $store): JsonResponse
    {
        $date = $request->date ?? now()->toDateString();

        $sales = $store->sales()
            ->whereDate('created_at', $date)
            ->where('status', 'completed')
            ->get();

        return response()->json([
            'date'            => $date,
            'total_sales'     => $sales->count(),
            'total_revenue'   => $sales->sum('total'),
            'total_taxable'   => $sales->sum('total_taxable'),
            'total_vat'       => $sales->sum('total_vat'),
            'cash_sales'      => $sales->whereIn('payment_method', ['cash', 'mixed'])->sum('total'),
            'card_sales'      => $sales->whereIn('payment_method', ['card', 'mixed'])->sum('total'),
            'refunds'         => $store->sales()->whereDate('created_at', $date)->where('status', 'refunded')->count(),
        ]);
    }

    public function monthly(Request $request, Store $store): JsonResponse
    {
        $year  = $request->year  ?? now()->year;
        $month = $request->month ?? now()->month;

        $daily = Sale::where('store_id', $store->id)
            ->where('status', 'completed')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as revenue, SUM(total_vat) as vat')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'year'          => $year,
            'month'         => $month,
            'total_revenue' => $daily->sum('revenue'),
            'total_vat'     => $daily->sum('vat'),
            'total_sales'   => $daily->sum('count'),
            'daily'         => $daily,
        ]);
    }

    public function vatSummary(Request $request, Store $store): JsonResponse
    {
        $request->validate([
            'from' => 'required|date',
            'to'   => 'required|date|after_or_equal:from',
        ]);

        $sales = $store->sales()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$request->from, $request->to . ' 23:59:59'])
            ->get();

        $vatSummary = [];
        foreach ($sales as $sale) {
            foreach (($sale->vat_breakdown ?? []) as $rate => $data) {
                if (!isset($vatSummary[$rate])) {
                    $vatSummary[$rate] = ['taxable' => 0, 'vat' => 0, 'total' => 0];
                }
                $vatSummary[$rate]['taxable'] += $data['taxable'];
                $vatSummary[$rate]['vat']     += $data['vat'];
                $vatSummary[$rate]['total']   += $data['taxable'] + $data['vat'];
            }
        }

        ksort($vatSummary);

        return response()->json([
            'from'        => $request->from,
            'to'          => $request->to,
            'vat_summary' => $vatSummary,
        ]);
    }

    public function cashSummary(Request $request, Store $store): JsonResponse
    {
        $sessions = $store->cashSessions()
            ->with('movements')
            ->when($request->from, fn ($q, $d) => $q->whereDate('opened_at', '>=', $d))
            ->when($request->to,   fn ($q, $d) => $q->whereDate('opened_at', '<=', $d))
            ->orderByDesc('opened_at')
            ->get();

        return response()->json($sessions->map(fn ($session) => [
            'id'               => $session->id,
            'opened_at'        => $session->opened_at,
            'closed_at'        => $session->closed_at,
            'operator'         => $session->operator?->name,
            'opening_balance'  => $session->opening_balance,
            'closing_balance'  => $session->closing_balance,
            'expected_cash'    => $session->expected_cash,
            'difference'       => $session->difference,
            'status'           => $session->status,
            'total_sales_in'   => $session->movements->where('type', 'sale_in')->sum('amount'),
            'total_cash_out'   => $session->movements->whereIn('type', ['cash_out', 'supplier_payment'])->sum('amount'),
        ]));
    }

    public function topProducts(Request $request, Store $store): JsonResponse
    {
        $request->validate([
            'from'  => 'required|date',
            'to'    => 'required|date|after_or_equal:from',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        $top = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.store_id', $store->id)
            ->where('sales.status', 'completed')
            ->whereBetween('sales.created_at', [$request->from, $request->to . ' 23:59:59'])
            ->selectRaw('product_name, product_sku, SUM(quantity) as total_qty, SUM(line_total) as total_revenue')
            ->groupBy('product_name', 'product_sku')
            ->orderByDesc('total_revenue')
            ->limit($request->limit ?? 10)
            ->get();

        return response()->json($top);
    }
}
