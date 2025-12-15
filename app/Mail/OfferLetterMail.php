<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Candidate;

class OfferLetterMail extends Mailable
{
    use Queueable, SerializesModels;

    public $candidate; // Candidate details to be passed to the view

    /**
     * Create a new message instance.
     */
    public function __construct(Candidate $candidate)
    {
        $this->candidate = $candidate;
    }

    /**
     * Build the message.
     */
   
    public function build()
    {
        return $this->subject('Offer Letter')
            ->view('emails.offer_letter') // Create this view
            ->with([
                'candidateName' => $this->candidate->firstName . ' ' . $this->candidate->lastName,
                'position' => $this->candidate->viewDesignation->title,
                'department' => $this->candidate->viewDepartment->title,
                'acceptLink' => route('offer.accept', ['token' => $this->candidate->offer_token]),
                'rejectLink' => route('offer.reject', ['token' => $this->candidate->offer_token]),
            ]);
    }

   
}
