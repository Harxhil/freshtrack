<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class EmailVerificationCodeMail extends Mailable
{
    public $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function build()
    {
        return $this->subject('Verify Your Email - FreshTrack')
            ->view('emails.verify-code');
    }
}
