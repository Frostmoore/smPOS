<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\CashSession;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CashSessionController extends Controller
{
    public function index(Request $request, Store $store): JsonResponse
    {
        $sessions = $store->cashSessions()
            ->with('operator', 'register')
            ->orderByDesc('opened_at')
            ->paginate($request->per_page ?? 20);

        return response()->json($sessions);
    }

    public function active(Store $store): JsonResponse
    {
        $session = $store->cashSessions()
            ->where('status', 'open')
            ->with('operator', 'register')
            ->latest('opened_at')
            ->first();

        return response()->json($session);
    }

    public function open(Request $request, Store $store): JsonResponse
    {
        $data = $request->validate([
            'register_id'      => 'required|exists:cash_registers,id',
            'opening_balance'  => 'required|numeric|min:0',
            'notes'            => 'nullable|string',
        ]);

        $register = CashRegister::findOrFail($data['register_id']);

        if ($register->store_id !== $store->id) {
            return response()->json(['message' => 'Cassa non appartenente a questo negozio.'], 422);
        }

        $existing = $store->cashSessions()->where('status', 'open')->exists();
        if ($existing) {
            return response()->json(['message' => 'Esiste già una sessione aperta per questo negozio.'], 422);
        }

        $session = CashSession::create([
            'register_id'     => $register->id,
            'store_id'        => $store->id,
            'operator_id'     => $request->user()->id,
            'opened_at'       => now(),
            'opening_balance' => $data['opening_balance'],
            'notes'           => $data['notes'] ?? null,
            'status'          => 'open',
        ]);

        CashMovement::create([
            'session_id'  => $session->id,
            'store_id'    => $store->id,
            'created_by'  => $request->user()->id,
            'type'        => 'opening',
            'amount'      => $data['opening_balance'],
            'note'        => 'Apertura turno',
        ]);

        return response()->json($session->load('operator', 'register'), 201);
    }

    public function show(CashSession $session): JsonResponse
    {
        return response()->json($session->load('operator', 'register', 'movements.createdBy'));
    }

    public function close(Request $request, CashSession $session): JsonResponse
    {
        if ($session->status === 'closed') {
            return response()->json(['message' => 'Sessione già chiusa.'], 422);
        }

        $data = $request->validate([
            'closing_balance' => 'required|numeric|min:0',
            'notes'           => 'nullable|string',
        ]);

        $expected = $session->calculateExpectedCash();
        $diff     = round((float) $data['closing_balance'] - $expected, 2);

        $session->update([
            'closed_at'       => now(),
            'closing_balance' => $data['closing_balance'],
            'expected_cash'   => $expected,
            'difference'      => $diff,
            'notes'           => $data['notes'] ?? $session->notes,
            'status'          => 'closed',
        ]);

        CashMovement::create([
            'session_id' => $session->id,
            'store_id'   => $session->store_id,
            'created_by' => $request->user()->id,
            'type'       => 'closing',
            'amount'     => $data['closing_balance'],
            'note'       => 'Chiusura turno',
        ]);

        return response()->json($session->load('operator', 'register'));
    }
}
