<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * E-mail d'activation (UC01) : contient le code a saisir dans
 * l'application pour passer a l'etape suivante.
 */
class CodeActivation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $utilisateur,
        public string $code,
        public int $minutes = 15,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre code d\'activation DIGITAL-BOARD',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.code_activation',
            with: [
                'nom' => $this->utilisateur->nomComplet(),
                'matricule' => $this->utilisateur->matricule,
                'code' => $this->code,
                'minutes' => $this->minutes,
            ],
        );
    }
}
