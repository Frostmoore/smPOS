<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CashMovement;
use App\Models\CashSession;
use App\Models\FiscalReceipt;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request, Store $store): JsonResponse
    {
        $sales = $store->sales()
            ->with('operator', 'customer')
            ->when($request->status,   fn ($q, $s) => $q->where('status', $s))
            ->when($request->date,     fn ($q, $d) => $q->whereDate('created_at', $d))
            ->orderByDesc('created_at')
            ->paginate($request->per_page ?? 30);

        return response()->json($sales);
    }

    public function create(Request $request, Store $store): JsonResponse
    {
        $data = $request->validate([
            'session_id'  => 'required|exists:cash_sessions,id',
            'customer_id' => 'nullable|exists:customers,id',
            'notes'       => 'nullable|string',
        ]);

        $session = CashSession::findOrFail($data['session_id']);
        if ($session->store_id !== $store->id || $session->status !== 'open') {
            return response()->json(['message' => 'Sessione non valida o chiusa.'], 422);
        }

        $saleNumber = $this->generateSaleNumber($store);

        $sale = Sale::create([
            'store_id'    => $store->id,
            'session_id'  => $session->id,
            'operator_id' => $request->user()->id,
            'customer_id' => $data['customer_id'] ?? null,
            'sale_number' => $saleNumber,
            'status'      => 'draft',
            'notes'       => $data['notes'] ?? null,
        ]);

        return response()->json($sale->load('operator', 'customer', 'items'), 201);
    }

    public function show(Sale $sale): JsonResponse
    {
        return response()->json($sale->load('operator', 'customer', 'items.product', 'payments', 'fiscalReceipt'));
    }

    public function addItem(Request $request, Sale $sale): JsonResponse
    {
        if ($sale->status !== 'draft') {
            return response()->json(['message' => 'Non puoi modificare una vendita già completata.'], 422);
        }

        $data = $request->validate([
            'product_id'       => 'nullable|exists:products,id',
            'product_name'     => 'required_without:product_id|string|max:255',
            'quantity'         => 'required|numeric|min:0.001',
            'unit_price'       => 'required|numeric|min:0',
            'vat_rate'         => 'required|in:0,4,5,10,22',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $product    = $data['product_id'] ? Product::find($data['product_id']) : null;
        $lines      = SaleItem::calculateLines(
            (float) $data['unit_price'],
            (float) $data['quantity'],
            (float) $data['vat_rate'],
            (float) ($data['discount_percent'] ?? 0)
        );

        $item = $sale->items()->create([
            'product_id'       => $data['product_id'] ?? null,
            'product_name'     => $product?->name ?? $data['product_name'],
            'product_sku'      => $product?->sku,
            'quantity'         => $data['quantity'],
            'unit_price'       => $data['unit_price'],
            'vat_rate'         => $data['vat_rate'],
            'discount_percent' => $data['discount_percent'] ?? 0,
            'line_subtotal'    => $lines['lineSubtotal'],
            'line_discount'    => $lines['lineDiscount'],
            'line_taxable'     => $lines['lineTaxable'],
            'line_vat'         => $lines['lineVat'],
            'line_total'       => $lines['lineTotal'],
        ]);

        $sale->refresh()->recalculateTotals();

        return response()->json($sale->fresh()->load('items', 'payments'), 201);
    }

    public function updateItem(Request $request, Sale $sale, SaleItem $item): JsonResponse
    {
        if ($sale->status !== 'draft') {
            return response()->json(['message' => 'Non puoi modificare una vendita già completata.'], 422);
        }

        $data = $request->validate([
            'quantity'         => 'sometimes|numeric|min:0.001',
            'unit_price'       => 'sometimes|numeric|min:0',
            'vat_rate'         => 'sometimes|in:0,4,5,10,22',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $lines = SaleItem::calculateLines(
            (float) ($data['unit_price'] ?? $item->unit_price),
            (float) ($data['quantity'] ?? $item->quantity),
            (float) ($data['vat_rate'] ?? $item->vat_rate),
            (float) ($data['discount_percent'] ?? $item->discount_percent)
        );

        $item->update(array_merge($data, [
            'line_subtotal' => $lines['lineSubtotal'],
            'line_discount' => $lines['lineDiscount'],
            'line_taxable'  => $lines['lineTaxable'],
            'line_vat'      => $lines['lineVat'],
            'line_total'    => $lines['lineTotal'],
        ]));

        $sale->refresh()->recalculateTotals();

        return response()->json($sale->fresh()->load('items', 'payments'));
    }

    public function removeItem(Sale $sale, SaleItem $item): JsonResponse
    {
        if ($sale->status !== 'draft') {
            return response()->json(['message' => 'Non puoi modificare una vendita già completata.'], 422);
        }

        $item->delete();
        $sale->refresh()->recalculateTotals();

        return response()->json($sale->fresh()->load('items', 'payments'));
    }

    public function applyDiscount(Request $request, Sale $sale): JsonResponse
    {
        if ($sale->status !== 'draft') {
            return response()->json(['message' => 'Non puoi modificare una vendita già completata.'], 422);
        }

        $data = $request->validate([
            'discount_percent' => 'required|numeric|min:0|max:100',
        ]);

        $sale->update(['discount_percent' => $data['discount_percent']]);
        $sale->refresh()->recalculateTotals();

        return response()->json($sale->fresh()->load('items', 'payments'));
    }

    public function pay(Request $request, Sale $sale): JsonResponse
    {
        if ($sale->status !== 'draft') {
            return response()->json(['message' => 'Vendita già completata o annullata.'], 422);
        }

        if ($sale->items()->count() === 0) {
            return response()->json(['message' => 'Non puoi completare una vendita senza prodotti.'], 422);
        }

        $data = $request->validate([
            'method'          => 'required|in:cash,card,mixed',
            'amount_cash'     => 'required_if:method,cash,mixed|nullable|numeric|min:0',
            'amount_card'     => 'required_if:method,card,mixed|nullable|numeric|min:0',
            'amount_tendered' => 'nullable|numeric|min:0',  // solo cash: importo fornito
            'transaction_ref' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($sale, $data, $request) {
            $total = (float) $sale->total;

            if ($data['method'] === 'cash') {
                $tendered    = (float) ($data['amount_tendered'] ?? $total);
                $changeGiven = max(0, round($tendered - $total, 2));

                SalePayment::create([
                    'sale_id'         => $sale->id,
                    'method'          => 'cash',
                    'amount'          => $total,
                    'amount_tendered' => $tendered,
                    'change_given'    => $changeGiven,
                ]);

                CashMovement::create([
                    'session_id' => $sale->session_id,
                    'store_id'   => $sale->store_id,
                    'created_by' => $request->user()->id,
                    'type'       => 'sale_in',
                    'amount'     => $total,
                    'reference'  => $sale->sale_number,
                    'note'       => "Incasso vendita {$sale->sale_number}",
                ]);
            } elseif ($data['method'] === 'card') {
                SalePayment::create([
                    'sale_id'         => $sale->id,
                    'method'          => 'card',
                    'amount'          => $total,
                    'transaction_ref' => $data['transaction_ref'] ?? null,
                ]);
            } else {
                // mixed
                $cashAmount = (float) $data['amount_cash'];
                $cardAmount = (float) $data['amount_card'];

                SalePayment::create([
                    'sale_id'         => $sale->id,
                    'method'          => 'cash',
                    'amount'          => $cashAmount,
                    'amount_tendered' => $cashAmount,
                    'change_given'    => 0,
                ]);
                SalePayment::create([
                    'sale_id'         => $sale->id,
                    'method'          => 'card',
                    'amount'          => $cardAmount,
                    'transaction_ref' => $data['transaction_ref'] ?? null,
                ]);

                if ($cashAmount > 0) {
                    CashMovement::create([
                        'session_id' => $sale->session_id,
                        'store_id'   => $sale->store_id,
                        'created_by' => $request->user()->id,
                        'type'       => 'sale_in',
                        'amount'     => $cashAmount,
                        'reference'  => $sale->sale_number,
                    ]);
                }
            }

            $sale->update([
                'payment_method' => $data['method'],
                'status'         => 'completed',
            ]);
        });

        return response()->json($sale->fresh()->load('items.product', 'payments', 'fiscalReceipt'));
    }

    public function refund(Request $request, Sale $sale): JsonResponse
    {
        if ($sale->status !== 'completed') {
            return response()->json(['message' => 'Solo le vendite completate possono essere rimborsate.'], 422);
        }

        DB::transaction(function () use ($sale, $request) {
            if ($sale->payment_method !== 'card') {
                CashMovement::create([
                    'session_id' => $sale->session_id,
                    'store_id'   => $sale->store_id,
                    'created_by' => $request->user()->id,
                    'type'       => 'sale_refund',
                    'amount'     => $sale->total,
                    'reference'  => $sale->sale_number,
                    'note'       => "Rimborso vendita {$sale->sale_number}",
                ]);
            }

            $sale->update(['status' => 'refunded']);
        });

        return response()->json($sale->fresh());
    }

    public function cancel(Request $request, Sale $sale): JsonResponse
    {
        if ($sale->status !== 'draft') {
            return response()->json(['message' => 'Solo le bozze possono essere annullate.'], 422);
        }

        $sale->update(['status' => 'cancelled']);
        return response()->json($sale->fresh());
    }

    private function generateSaleNumber(Store $store): string
    {
        $year  = now()->format('Y');
        $last  = Sale::where('store_id', $store->id)
            ->whereYear('created_at', $year)
            ->count();

        return sprintf('%s-%s-%05d', $store->id, $year, $last + 1);
    }
}
