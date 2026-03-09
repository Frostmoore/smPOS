<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $stores = Store::with('owner')->paginate(20);
        } elseif ($user->hasRole('shop_owner')) {
            $stores = Store::where('owner_id', $user->id)->with('owner')->paginate(20);
        } else {
            $stores = $user->stores()->with('owner')->paginate(20);
        }

        return response()->json($stores);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'address'            => 'nullable|string',
            'city'               => 'nullable|string|max:100',
            'zip_code'           => 'nullable|string|max:20',
            'country'            => 'nullable|string|max:100',
            'phone'              => 'nullable|string|max:30',
            'email'              => 'nullable|email',
            'vat_number'         => 'nullable|string|max:20',
            'fiscal_code'        => 'nullable|string|max:20',
            'sdi_recipient_code' => 'nullable|string|max:10',
            'timezone'           => 'nullable|string|max:60',
            'currency'           => 'nullable|string|max:10',
        ]);

        $user = $request->user();
        $ownerId = $user->hasRole('admin') && $request->owner_id
            ? $request->owner_id
            : $user->id;

        $slug = Str::slug($data['name']);
        $unique = $slug;
        $i = 1;
        while (Store::where('slug', $unique)->exists()) {
            $unique = "{$slug}-{$i}";
            $i++;
        }

        $store = Store::create(array_merge($data, [
            'owner_id' => $ownerId,
            'slug'     => $unique,
        ]));

        return response()->json($store->load('owner'), 201);
    }

    public function show(Store $store): JsonResponse
    {
        $this->authorizeStoreAccess($store);
        return response()->json($store->load('owner', 'operators', 'cashRegisters'));
    }

    public function update(Request $request, Store $store): JsonResponse
    {
        $this->authorizeStoreAccess($store);

        $data = $request->validate([
            'name'               => 'sometimes|string|max:255',
            'address'            => 'nullable|string',
            'city'               => 'nullable|string|max:100',
            'zip_code'           => 'nullable|string|max:20',
            'country'            => 'nullable|string|max:100',
            'phone'              => 'nullable|string|max:30',
            'email'              => 'nullable|email',
            'vat_number'         => 'nullable|string|max:20',
            'fiscal_code'        => 'nullable|string|max:20',
            'sdi_recipient_code' => 'nullable|string|max:10',
            'timezone'           => 'nullable|string|max:60',
            'currency'           => 'nullable|string|max:10',
            'active'             => 'sometimes|boolean',
        ]);

        $store->update($data);
        return response()->json($store->load('owner'));
    }

    public function destroy(Store $store): JsonResponse
    {
        $this->authorize('stores.delete');
        $store->delete();
        return response()->json(null, 204);
    }

    public function attachOperator(Request $request, Store $store): JsonResponse
    {
        $this->authorizeStoreAccess($store);
        $request->validate(['user_id' => 'required|exists:users,id']);

        $user = User::findOrFail($request->user_id);
        if (!$user->hasRole('operator')) {
            return response()->json(['message' => 'L\'utente deve avere il ruolo operator.'], 422);
        }

        $store->operators()->syncWithoutDetaching([$request->user_id]);
        return response()->json(['message' => 'Operatore aggiunto.']);
    }

    public function detachOperator(Store $store, User $user): JsonResponse
    {
        $this->authorizeStoreAccess($store);
        $store->operators()->detach($user->id);
        return response()->json(['message' => 'Operatore rimosso.']);
    }

    private function authorizeStoreAccess(Store $store): void
    {
        $user = auth()->user();
        if ($user->hasRole('admin')) return;
        if ($user->hasRole('shop_owner') && $store->owner_id === $user->id) return;
        if ($user->stores()->where('store_id', $store->id)->exists()) return;
        abort(403);
    }
}
