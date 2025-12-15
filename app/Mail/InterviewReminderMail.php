<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\candidate_interview_schedule;

class InterviewReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $candidate; // Candidate details to be passed to the view

    /**
     * Create a new message instance.
     */
    public function __construct(candidate_interview_schedule $candidate)
    {
        $this->candidate = $candidate;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Interview Reminder')
                    ->view('emails.interviewReminder')
                    ->with([
                        'candidateName' => $this->candidate->candidate_name,
                        'interviewDate' => $this->candidate->interview_date,
                        'interviewTime' => $this->candidate->interview_time,
                        'interviewLink' => $this->candidate->mode === 'online' ? $this->candidate->link : null,
                    ]);
    }
}
