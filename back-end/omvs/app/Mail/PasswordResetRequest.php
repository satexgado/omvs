<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct($token, $userName)
    {
        $this->token = $token;
        $this->userName = $userName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('noreply@pharma-garde.com', 'pharma-garde.com')
            ->subject('Rénitialisation du mot de passe')
            ->markdown('password.send-token')
            ->with([
                'token' => 'localhost:8000/api/password/find-token/'.$this->token,
                'userName' => $this->userName
            ]);
    }
}
