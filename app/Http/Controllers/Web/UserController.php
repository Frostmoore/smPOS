<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        if (!$request->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);

        $users = User::with('roles')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
            ->when($request->role,   fn ($q, $r) => $q->role($r))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Users/Index', [
            'users'   => $users,
            'filters' => $request->only('search', 'role'),
        ]);
    }

    public function create(): Response
    {
        if (!request()->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);
        return Inertia::render('Users/Form', ['user' => null]);
    }

    public function store(Request $request)
    {
        if (!$request->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);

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

        return redirect()->route('users.index')->with('success', 'Utente creato.');
    }

    public function edit(User $user): Response
    {
        if (!request()->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);
        return Inertia::render('Users/Form', ['user' => $user->load('roles')]);
    }

    public function update(Request $request, User $user)
    {
        if (!$request->user()->hasAnyRole(['admin', 'shop_owner'])) abort(403);

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,{$user->id}",
            'password' => 'nullable|string|min:8',
            'phone'    => 'nullable|string|max:30',
            'role'     => 'required|in:admin,shop_owner,operator',
            'active'   => 'boolean',
        ]);

        $updateData = [
            'name'   => $data['name'],
            'email'  => $data['email'],
            'phone'  => $data['phone'] ?? null,
            'active' => $data['active'] ?? true,
        ];
        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);
        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('success', 'Utente aggiornato.');
    }

    public function destroy(User $user)
    {
        if (!request()->user()->hasRole('admin')) abort(403);

        if ($user->id === request()->user()->id) {
            return back()->with('error', 'Non puoi eliminare te stesso.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utente eliminato.');
    }
}
