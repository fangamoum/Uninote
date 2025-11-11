<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class UserInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    /**
     * Crée une nouvelle instance du message.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Définir l’enveloppe de l’e-mail.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation à rejoindre le système',
        );
    }

    /**
     * Définir le contenu de l’e-mail.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invite',
            with: [
                'user' => $this->user,
                'inviteUrl' => url('/form/' . $this->user->invite_token),

            ],
        );
    }

    /**
     * Pièces jointes éventuelles (aucune ici).
     */
    public function attachments(): array
    {
        return [];
    }
}
