<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetSuccess extends Mailable
{
    use Queueable, SerializesModels;
    protected $userName;
    
    public function __construct($userName)
    {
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
            ->subject('Confirmation du changement de mot de passe')
            ->markdown('password.reset-success')
            ->with([
                'userName' => $this->userName
            ]);
    }
}
