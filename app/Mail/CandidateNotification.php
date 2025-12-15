<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class CandidateNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $candidateDetails;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($candidateDetails)
    {
        $this->candidateDetails = $candidateDetails;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.candidate-notification')
                    ->with('candidateDetails', $this->candidateDetails)
                    ->subject('Application Status');
    }
}
