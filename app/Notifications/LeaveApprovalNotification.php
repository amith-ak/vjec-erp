<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveApprovalNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $leaveApprover,$leave,$employee,$leaveType)
    {
        $this->user     =    $leaveApprover ;
        $this->employee =    $employee ;
        $this->leave    =    $leave ;
        $this->leaveName =   $leaveType;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
        ->from('erp@vjec.ac.in')
        ->subject('Leave Request!')            
        ->markdown('emails.leave-approval',['user'=>$this->user,'leave'=>$this->leave,'employee'=>$this->employee,'leaveName'=>$this->leaveName]);
    
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
