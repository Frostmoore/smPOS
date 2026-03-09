<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('users.view');

        $users = User::with('roles')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
            ->when($request->role,   fn ($q, $r) => $q->role($r))
            ->orderBy('name')
            ->paginate($request->per_page ?? 20);

        return response()->json($users);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('users.create');

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'phone'    => 'nullable|string|max:30',
            'role'     => 'required|in:admin,shop_owner,operator',
            'active'   => 'boolean',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'phone'    => $data['phone'] ?? null,
            'active'   => $data['active'] ?? true,
        ]);

        $user->assignRole($data['role']);

        return response()->json($user->load('roles'), 201);
    }

    public function show(User $user): JsonResponse
    {
        $this->authorize('users.view');
        return response()->json($user->load('roles', 'stores'));
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $this->authorize('users.edit');

        $data = $request->validate([
            'name'     => 'sometimes|string|max:255',
            'email'    => "sometimes|email|unique:users,email,{$user->id}",
            'password' => 'sometimes|string|min:8',
            'phone'    => 'nullable|string|max:30',
            'role'     => 'sometimes|in:admin,shop_owner,operator',
            'active'   => 'sometimes|boolean',
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        if (isset($data['role'])) {
            $user->syncRoles([$data['role']]);
            unset($data['role']);
        }

        $user->update($data);

        return response()->json($user->load('roles'));
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('users.delete');

        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Non puoi eliminare te stesso.'], 422);
        }

        $user->delete();
        return response()->json(null, 204);
    }
}
