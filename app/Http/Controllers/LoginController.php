<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Afficher la page de connexion
    public function showLogin()
    {
        if (session('user_id')) {
            return redirect()->route('contacts.index');
        }
        
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifiant' => 'required',
            'mot_de_passe' => 'required'
        ], [
            'identifiant.required' => 'L\'identifiant est obligatoire.',
            'mot_de_passe.required' => 'Le mot de passe est obligatoire.'
        ]);

        // Chercher l'utilisateur par email OU par nom
        $user = User::where('email', $request->identifiant)
                    ->orWhere('name', $request->identifiant)
                    ->first();

        // Vérifier si l'utilisateur existe et si le mot de passe est correct
        if ($user && Hash::check($request->mot_de_passe, $user->password)) {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name
            ]);
            return redirect()->route('contacts.index')->with('success', 'Connexion réussie !');
        }

        return back()->withErrors(['error' => 'Identifiant ou mot de passe incorrect.'])->withInput();
    }

    // Afficher la page d'inscription
    public function showRegister()
    {
        if (session('user_id')) {
            return redirect()->route('contacts.index');
        }
        
        return view('register');
    }

    // Traiter l'inscription
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email n\'est pas valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.'
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Connecter automatiquement l'utilisateur
        session([
            'user_id' => $user->id,
            'user_name' => $user->name
        ]);

        return redirect()->route('contacts.index')->with('success', 'Compte créé avec succès !');
    }

    // Déconnexion
    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Déconnexion réussie.');
    }
}