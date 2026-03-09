<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CashMovement;
use App\Models\CashSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CashMovementController extends Controller
{
    public function index(CashSession $session): JsonResponse
    {
        $movements = $session->movements()
            ->with('createdBy')
            ->orderBy('moved_at')
            ->get();

        return response()->json($movements);
    }

    public function store(Request $request, CashSession $session): JsonResponse
    {
        if ($session->status === 'closed') {
            return response()->json(['message' => 'Impossibile aggiungere movimenti a una sessione chiusa.'], 422);
        }

        $data = $request->validate([
            'type'      => 'required|in:cash_in,cash_out,supplier_payment',
            'amount'    => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:255',
            'note'      => 'nullable|string',
        ]);

        $movement = CashMovement::create([
            'session_id' => $session->id,
            'store_id'   => $session->store_id,
            'created_by' => $request->user()->id,
            'type'       => $data['type'],
            'amount'     => $data['amount'],
            'reference'  => $data['reference'] ?? null,
            'note'       => $data['note'] ?? null,
        ]);

        return response()->json($movement->load('createdBy'), 201);
    }
}
