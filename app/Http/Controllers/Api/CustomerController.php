<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request, Store $store): JsonResponse
    {
        $customers = $store->customers()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
                ->orWhere('fiscal_code', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate($request->per_page ?? 20);

        return response()->json($customers);
    }

    public function store(Request $request, Store $store): JsonResponse
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'fiscal_code'        => 'nullable|string|max:20',
            'vat_number'         => 'nullable|string|max:20',
            'email'              => 'nullable|email',
            'phone'              => 'nullable|string|max:30',
            'address'            => 'nullable|string',
            'city'               => 'nullable|string|max:100',
            'zip_code'           => 'nullable|string|max:20',
            'sdi_recipient_code' => 'nullable|string|max:10',
            'notes'              => 'nullable|string',
        ]);

        $customer = $store->customers()->create($data);
        return response()->json($customer, 201);
    }

    public function show(Customer $customer): JsonResponse
    {
        return response()->json($customer);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $data = $request->validate([
            'name'               => 'sometimes|string|max:255',
            'fiscal_code'        => 'nullable|string|max:20',
            'vat_number'         => 'nullable|string|max:20',
            'email'              => 'nullable|email',
            'phone'              => 'nullable|string|max:30',
            'address'            => 'nullable|string',
            'city'               => 'nullable|string|max:100',
            'zip_code'           => 'nullable|string|max:20',
            'sdi_recipient_code' => 'nullable|string|max:10',
            'notes'              => 'nullable|string',
            'active'             => 'sometimes|boolean',
        ]);

        $customer->update($data);
        return response()->json($customer);
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();
        return response()->json(null, 204);
    }
}
