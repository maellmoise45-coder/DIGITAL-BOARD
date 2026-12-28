<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * UC01 (activation) et UC02 (connexion / deconnexion).
 */
class AuthController
{
    /* ------------------------------------------------------------------ */
    /* UC01 - S'activer un compte                                          */
    /* ------------------------------------------------------------------ */

    public function activationFormulaire()
    {
        return view('auth.activation');
    }

    /** Etape 1 : matricule + date de naissance + code recu par e-mail. */
    public function activationVerifier(Request $request)
    {
        $donnees = $request->validate([
            'matricule' => ['required', 'string', 'max:50'],
            'date_naissance' => ['required', 'date'],
            'code' => ['required', 'string', 'max:8'],
        ], [
            'date_naissance.required' => 'La date de naissance est obligatoire.',
        ]);

        $utilisateur = User::where('matricule', $donnees['matricule'])->first();

        if ($utilisateur === null || $utilisateur->date_naissance === null
            || $utilisateur->date_naissance->format('Y-m-d') !== $donnees['date_naissance']) {
            return back()
                ->withInput()
                ->withErrors(['matricule' => 'Compte introuvable : matricule ou date de naissance erroné.']);
        }

        if ($utilisateur->actif) {
            return back()->withInput()->withErrors(['matricule' => 'Ce compte est déjà activé, connectez-vous.']);
        }

        $codeSaisi = strtoupper(trim($donnees['code']));
        if ($utilisateur->code_activation === null || $utilisateur->code_activation !== $codeSaisi) {
            return back()->withInput()->withErrors(['code' => 'Code erroné. Vérifiez le code reçu par e-mail.']);
        }

        if ($utilisateur->code_expire_le !== null && $utilisateur->code_expire_le->isPast()) {
            return back()->withInput()->withErrors(['code' => 'Ce code a expiré. Demandez un nouveau code à l\'administrateur.']);
        }

        $request->session()->put('activation_user', $utilisateur->id);

        return redirect('/activation/mot-de-passe');
    }

    /** Etape 2 : choix du mot de passe. */
    public function activationMotDePasse(Request $request)
    {
        if (! $request->session()->has('activation_user')) {
            return redirect('/activation');
        }

        return view('auth.mot_de_passe');
    }

    public function activationFinaliser(Request $request)
    {
        $donnees = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        $id = $request->session()->pull('activation_user');
        $utilisateur = User::find($id);

        if ($utilisateur === null) {
            return redirect('/activation')->withErrors(['matricule' => 'Session expirée, recommencez.']);
        }

        $utilisateur->update([
            'actif' => true,
            'password' => Hash::make($donnees['password']),
            'code_activation' => null,
            'code_expire_le' => null,
        ]);

        Auth::login($utilisateur);
        $request->session()->regenerate();

        return redirect('/')->with('succes', 'Votre compte est activé. Bienvenue, ' . $utilisateur->nomComplet() . ' !');
    }

    /* ------------------------------------------------------------------ */
    /* UC02 - Se connecter / se deconnecter                                */
    /* ------------------------------------------------------------------ */

    public function connexionFormulaire()
    {
        return view('auth.connexion');
    }

    public function connexion(Request $request)
    {
        $donnees = $request->validate([
            'matricule' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $utilisateur = User::where('matricule', $donnees['matricule'])->first();

        if ($utilisateur === null || $utilisateur->password === null
            || ! Hash::check($donnees['password'], $utilisateur->password)) {
            return back()
                ->withInput()
                ->withErrors(['matricule' => 'Matricule ou mot de passe erroné.']);
        }

        if (! $utilisateur->actif) {
            return redirect('/activation')
                ->withInput()
                ->withErrors(['matricule' => 'Ce compte n\'est pas encore activé (UC01).']);
        }

        Auth::login($utilisateur, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/')->with('succes', 'Bonjour ' . $utilisateur->nomComplet() . ' !');
    }

    public function deconnexion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('succes', 'Vous êtes déconnecté.');
    }
}
