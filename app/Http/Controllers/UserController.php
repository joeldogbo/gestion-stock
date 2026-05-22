<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                abort(403, 'Accès réservé à l\'administrateur.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $users = User::withCount('movements')->orderBy('name')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,commercial,superviseur',
        ]);
        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        return redirect()->route('users.index')
            ->with('success', "Utilisateur « {$user->name} » créé.");
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => "required|email|unique:users,email,{$user->id}",
            'role'      => 'required|in:admin,commercial,superviseur',
            'password'  => 'nullable|min:8|confirmed',
            'is_active' => 'nullable|boolean',
        ]);
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        $validated['is_active'] = $request->has('is_active');
        $user->update($validated);
        return redirect()->route('users.index')
            ->with('success', "Utilisateur « {$user->name} » mis à jour.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($user->movements()->exists()) {
            return back()->with('error', "Impossible de supprimer « {$user->name} » : cet utilisateur a des mouvements de stock enregistrés.");
        }

        $name = $user->name;
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', "Utilisateur « {$name} » supprimé.");
    }
}
