<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class StoreController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user->hasRole('admin')) {
            $stores = Store::with('owner')->paginate(20);
        } else {
            $stores = $user->ownedStores()->with('owner')->paginate(20);
        }

        return Inertia::render('Stores/Index', ['stores' => $stores]);
    }

    public function create(): Response
    {
        return Inertia::render('Stores/Form', ['store' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'address'            => 'nullable|string',
            'city'               => 'nullable|string|max:100',
            'zip_code'           => 'nullable|string|max:20',
            'phone'              => 'nullable|string|max:30',
            'email'              => 'nullable|email',
            'vat_number'         => 'nullable|string|max:20',
            'fiscal_code'        => 'nullable|string|max:20',
            'sdi_recipient_code' => 'nullable|string|max:10',
        ]);

        $slug   = Str::slug($data['name']);
        $unique = $slug;
        $i = 1;
        while (Store::where('slug', $unique)->exists()) {
            $unique = "{$slug}-{$i}"; $i++;
        }

        Store::create(array_merge($data, [
            'owner_id' => $request->user()->id,
            'slug'     => $unique,
        ]));

        return redirect()->route('stores.index')->with('success', 'Negozio creato.');
    }

    public function edit(Store $store): Response
    {
        $user = request()->user();
        if (!$user->hasRole('admin') && $store->owner_id !== $user->id) abort(403);

        return Inertia::render('Stores/Form', ['store' => $store->load('operators')]);
    }

    public function update(Request $request, Store $store)
    {
        $user = $request->user();
        if (!$user->hasRole('admin') && $store->owner_id !== $user->id) abort(403);

        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'address'            => 'nullable|string',
            'city'               => 'nullable|string|max:100',
            'zip_code'           => 'nullable|string|max:20',
            'phone'              => 'nullable|string|max:30',
            'email'              => 'nullable|email',
            'vat_number'         => 'nullable|string|max:20',
            'fiscal_code'        => 'nullable|string|max:20',
            'sdi_recipient_code' => 'nullable|string|max:10',
            'active'             => 'boolean',
        ]);

        $store->update($data);
        return redirect()->route('stores.index')->with('success', 'Negozio aggiornato.');
    }

    public function destroy(Store $store)
    {
        if (!request()->user()->hasRole('admin')) abort(403);
        $store->delete();
        return redirect()->route('stores.index')->with('success', 'Negozio eliminato.');
    }
}
