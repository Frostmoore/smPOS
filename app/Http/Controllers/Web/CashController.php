<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\CashSession;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CashController extends Controller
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
        $store   = $storeId ? Store::find($storeId) : null;

        $activeSession = null;
        $sessions      = [];
        $registers     = [];

        if ($store) {
            $activeSession = $store->cashSessions()
                ->where('status', 'open')
                ->with('operator', 'register', 'movements')
                ->latest()
                ->first();

            $sessions = $store->cashSessions()
                ->with('operator', 'register')
                ->orderByDesc('opened_at')
                ->limit(10)
                ->get();

            $registers = $store->cashRegisters()->where('active', true)->get();
        }

        return Inertia::render('Cash/Index', [
            'stores'        => $stores,
            'currentStore'  => $store,
            'activeSession' => $activeSession,
            'sessions'      => $sessions,
            'registers'     => $registers,
        ]);
    }

    public function open(Request $request)
    {
        $data = $request->validate([
            'store_id'        => 'required|exists:stores,id',
            'register_id'     => 'required|exists:cash_registers,id',
            'opening_balance' => 'required|numeric|min:0',
        ]);

        $store = Store::findOrFail($data['store_id']);

        if ($store->cashSessions()->where('status', 'open')->exists()) {
            return back()->with('error', 'Esiste già una sessione aperta.');
        }

        $session = CashSession::create([
            'register_id'     => $data['register_id'],
            'store_id'        => $store->id,
            'operator_id'     => $request->user()->id,
            'opened_at'       => now(),
            'opening_balance' => $data['opening_balance'],
            'status'          => 'open',
        ]);

        CashMovement::create([
            'session_id' => $session->id,
            'store_id'   => $store->id,
            'created_by' => $request->user()->id,
            'type'       => 'opening',
            'amount'     => $data['opening_balance'],
            'note'       => 'Apertura turno',
        ]);

        return back()->with('success', 'Turno aperto.');
    }

    public function close(Request $request)
    {
        $data = $request->validate([
            'session_id'      => 'required|exists:cash_sessions,id',
            'closing_balance' => 'required|numeric|min:0',
        ]);

        $session  = CashSession::findOrFail($data['session_id']);
        $expected = $session->calculateExpectedCash();

        $session->update([
            'closed_at'       => now(),
            'closing_balance' => $data['closing_balance'],
            'expected_cash'   => $expected,
            'difference'      => round((float) $data['closing_balance'] - $expected, 2),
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

        return back()->with('success', 'Turno chiuso.');
    }

    public function movement(Request $request)
    {
        $data = $request->validate([
            'session_id' => 'required|exists:cash_sessions,id',
            'type'       => 'required|in:cash_in,cash_out,supplier_payment',
            'amount'     => 'required|numeric|min:0.01',
            'note'       => 'nullable|string',
        ]);

        $session = CashSession::findOrFail($data['session_id']);

        if ($session->status === 'closed') {
            return back()->with('error', 'Sessione chiusa.');
        }

        CashMovement::create([
            'session_id' => $session->id,
            'store_id'   => $session->store_id,
            'created_by' => $request->user()->id,
            'type'       => $data['type'],
            'amount'     => $data['amount'],
            'note'       => $data['note'] ?? null,
        ]);

        return back()->with('success', 'Movimento registrato.');
    }
}
