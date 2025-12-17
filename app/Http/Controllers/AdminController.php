<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // Vérifier si l'utilisateur connecté est admin
        $user = User::find(session('user_id'));
        
        if (!$user || !$user->is_admin) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer tous les utilisateurs avec leurs contacts
        $users = User::with('contacts')->get();
        return view('admin.users', compact('users'));
    }

    // Supprimer un utilisateur
    public function destroy(User $user)
    {
        // Vérifier si l'utilisateur connecté est admin
        $currentUser = User::find(session('user_id'));
        
        if (!$currentUser || !$currentUser->is_admin) {
            abort(403, 'Accès non autorisé');
        }

        // Empêcher l'admin de se supprimer lui-même
        if ($user->id === session('user_id')) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas vous supprimer vous-même.']);
        }

        // Supprimer l'utilisateur
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Utilisateur supprimé avec succès.');
    }
}