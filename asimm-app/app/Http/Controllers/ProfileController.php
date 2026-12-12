<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Montre le formulaire de profil de l'utilisateur connecté
    public function edit(Request $request)
    {
        // Récupère l'utilisateur connecté
        $user = $request->user();

        // Passe l'utilisateur à la vue
        return view('profile.edit', compact('user'));
    }

    // Met à jour le prénom, le nom et l'email de l'utilisateur connecté
    public function update(ProfileUpdateRequest $request)
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    }

    // Supprime le compte de l'utilisateur connecté
    public function destroy(Request $request)
    {
        // Demande le mot de passe actuel pour confirmer la suppression
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        // Récupère l'utilisateur connecté
        $user = $request->user();

        // Déconnecte l'utilisateur
        Auth::logout();

        // Supprime son compte de la base de données
        $user->delete();

        // Vide la session et régénère le jeton de sécurité
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirige vers la page d'accueil
        return redirect('/');
    }
}
