<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterviewBoardReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $job;
    public $member;
    public $interviewShedule;
    public $interviewSlots;
    /**
     * Create a new message instance.
     */
    public function __construct($job, $member,$interviewSlots,$interviewSchedule)
    {
        $this->job = $job;
        $this->member = $member;
        $this->interviewSlots=$interviewSlots;
        $this->interviewSchedule =$interviewSchedule;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Interview Reminder: ' . $this->job->title)
                            ->view('emails.interview_board_reminder')
                            ->with([
                                'job' => $this->job,
                                'member' => $this->member,
                                'interviewSlots' => $this->interviewSlots,
                                'interviewSchedule' => $this->interviewSchedule,
                            ]);
    }
}
