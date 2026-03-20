<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignRoleRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('isAdmin', User::class);

        $users = User::with('roles')
                    ->paginate(15);

        return view('users.index', compact('users'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Vérifie que l'utilisateur est admin ou voit son propre profil
        if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $documents = $user->documents()->paginate(10);
        $accessLogs = $user->accessLogs()->with('document')->orderBy('accessed_at', 'desc')->paginate(20);

        return view('users.show', compact('user', 'documents', 'accessLogs'));
    }

    /**
     * Show the form for editing roles.
     */
    public function editRoles(User $user)
    {
        $this->authorize('isAdmin', User::class);

        $roles = Role::all();
        $userRoles = $user->roles()->pluck('id')->toArray();

        return view('users.edit-roles', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the roles of the specified user.
     */
    public function updateRoles(AssignRoleRequest $request, User $user)
    {
        // L'autorisation est vérifiée dans la FormRequest

        $user->syncRoles($request->input('roles'));

        return redirect()->route('users.show', $user)
                       ->with('success', 'Rôles de l\'utilisateur mis à jour avec succès.');
    }

    /**
     * Display access history for the specified user.
     */
    public function accessHistory(User $user)
    {
        // Vérifie que l'utilisateur est admin ou voit son propre historique
        if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $accessLogs = $user->accessLogs()
                          ->with(['document' => function ($query) {
                              $query->withTrashed();
                          }])
                          ->orderBy('accessed_at', 'desc')
                          ->paginate(50);

        return view('users.access-history', compact('user', 'accessLogs'));
    }
}
