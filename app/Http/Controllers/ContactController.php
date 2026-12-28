<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

/** UC06 - Contacter le president des etudiants. */
class ContactController
{
    public function formulaire(Request $request)
    {
        return view('contact.formulaire');
    }

    public function envoyer(Request $request)
    {
        $donnees = $request->validate([
            'sujet' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'sujet.required' => 'Indiquez un sujet.',
            'message.required' => 'Écrivez votre message.',
        ]);

        Contact::create([
            'expediteur_id' => $request->user()->id,
            'sujet' => $donnees['sujet'],
            'message' => $donnees['message'],
        ]);

        return redirect('/')->with('succes', 'Votre message a été envoyé au président des étudiants.');
    }

    /** Boîte de réception du président (et de l'administrateur). */
    public function boite(Request $request)
    {
        $messages = Contact::with('expediteur')->orderByDesc('created_at')->get();

        return view('contact.boite', ['messages' => $messages]);
    }

    public function marquerLu(Request $request, int $id)
    {
        $message = Contact::findOrFail($id);
        $message->update(['lu' => true, 'traite_le' => now()]);

        return back()->with('succes', 'Message marqué comme traité.');
    }
}
