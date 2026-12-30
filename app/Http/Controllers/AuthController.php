<?php

namespace App\Http\Controllers;

use App\Mail\CodeActivation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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

    /**
     * Etape 1 : on envoie un code a l'adresse e-mail du compte.
     * (remplace l'ancienne date de naissance)
     */
    public function activationEnvoyerCode(Request $request)
    {
        $donnees = $request->validate([
            'matricule' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:190'],
        ], [
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'Cette adresse e-mail n\'est pas valide.',
        ]);

        $utilisateur = User::where('matricule', $donnees['matricule'])->first();

        // Message volontairement identique si le compte n'existe pas :
        // on ne dit pas a l'introuvable si le matricule ou l'e-mail est faux.
        $introuvable = 'Compte introuvable : matricule ou adresse e-mail erroné.';

        if ($utilisateur === null) {
            return back()->withInput()->withErrors(['matricule' => $introuvable]);
        }

        if ($utilisateur->actif) {
            return back()->withInput()->withErrors(['matricule' => 'Ce compte est déjà activé, connectez-vous.']);
        }

        if (strcasecmp(trim($utilisateur->email), trim($donnees['email'])) !== 0) {
            return back()->withInput()->withErrors(['email' => $introuvable]);
        }

        // Nouveau code a chaque envoi : 6 caracteres, valable 15 minutes.
        $code = strtoupper(Str::random(6));

        $utilisateur->update([
            'code_activation' => $code,
            'code_expire_le' => now()->addMinutes(15),
        ]);

        try {
            Mail::to($utilisateur->email)->send(new CodeActivation($utilisateur, $code, 15));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'email' => 'L\'envoi de l\'e-mail a échoué. Réessayez dans un instant.',
            ]);
        }

        $request->session()->put('activation_email', $utilisateur->email);

        return redirect('/activation/code')
            ->with('succes', 'Code envoyé à ' . $utilisateur->email . '. Vérifiez votre boîte mail.');
    }

    /** Etape 2 : saisie du code recu par e-mail. */
    public function activationCode()
    {
        if (! session()->has('activation_email')) {
            return redirect('/activation');
        }

        return view('auth.code', [
            'email' => session('activation_email'),
        ]);
    }

    /** Etape 2 (POST) : on verifie le code puis on passe au mot de passe. */
    public function activationVerifier(Request $request)
    {
        if (! session()->has('activation_email')) {
            return redirect('/activation');
        }

        $donnees = $request->validate([
            'code' => ['required', 'string', 'max:8'],
        ], [
            'code.required' => 'Le code est obligatoire.',
        ]);

        $utilisateur = User::where('email', session('activation_email'))->first();

        if ($utilisateur === null) {
            return redirect('/activation')->withErrors(['matricule' => 'Session expirée, recommencez.']);
        }

        if ($utilisateur->actif) {
            return redirect('/connexion')->withErrors(['matricule' => 'Ce compte est déjà activé, connectez-vous.']);
        }

        $codeSaisi = strtoupper(trim($donnees['code']));
        if ($utilisateur->code_activation === null || $utilisateur->code_activation !== $codeSaisi) {
            return back()->withInput()->withErrors(['code' => 'Code erroné. Vérifiez le code reçu par e-mail.']);
        }

        if ($utilisateur->code_expire_le !== null && $utilisateur->code_expire_le->isPast()) {
            return back()->withErrors(['code' => 'Ce code a expiré. Demandez un nouveau code.']);
        }

        $request->session()->put('activation_user', $utilisateur->id);

        return redirect('/activation/mot-de-passe');
    }

    /** Renvoyer un nouveau code (bouton "Renvoyer le code"). */
    public function activationRenvoyer(Request $request)
    {
        $email = session('activation_email');

        if ($email === null) {
            return redirect('/activation');
        }

        $utilisateur = User::where('email', $email)->first();

        if ($utilisateur === null || $utilisateur->actif) {
            return redirect('/activation');
        }

        $code = strtoupper(Str::random(6));
        $utilisateur->update([
            'code_activation' => $code,
            'code_expire_le' => now()->addMinutes(15),
        ]);

        try {
            Mail::to($utilisateur->email)->send(new CodeActivation($utilisateur, $code, 15));
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['code' => 'L\'envoi a échoué. Réessayez.']);
        }

        return back()->with('succes', 'Nouveau code envoyé à ' . $utilisateur->email . '.');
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
