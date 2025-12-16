<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        // Récupérer uniquement les contacts de l'utilisateur connecté
        $contacts = Contact::where('user_id', session('user_id'))->get();
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'telephone' => 'required|regex:/^[0-9]+$/',
            'email' => 'nullable|email'
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.regex' => 'Le numéro doit contenir uniquement des chiffres.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
        ]);

        // Créer le contact avec l'user_id
        Contact::create([
            'user_id' => session('user_id'),
            'nom' => $request->nom,
            'telephone' => $request->telephone,
            'email' => $request->email,
        ]);

        return redirect()->route('contacts.index')->with('success', 'Contact ajouté');
    }

    public function edit(Contact $contact)
    {
        // Vérifier que le contact appartient à l'utilisateur connecté
        if ($contact->user_id !== session('user_id')) {
            abort(403, 'Accès non autorisé');
        }

        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        // Vérifier que le contact appartient à l'utilisateur connecté
        if ($contact->user_id !== session('user_id')) {
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'nom' => 'required',
            'telephone' => 'required|regex:/^[0-9]+$/|unique:contacts,telephone,' . $contact->id,
            'email' => 'nullable|email'
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.unique' => 'Ce numéro existe déjà dans la liste.',
            'telephone.regex' => 'Le numéro doit contenir uniquement des chiffres.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
        ]);

        $contact->update($request->all());
        return redirect()->route('contacts.index')->with('success', 'Contact mis à jour');
    }

    public function destroy(Contact $contact)
    {
        // Vérifier que le contact appartient à l'utilisateur connecté
        if ($contact->user_id !== session('user_id')) {
            abort(403, 'Accès non autorisé');
        }

        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact supprimé');
    }
}