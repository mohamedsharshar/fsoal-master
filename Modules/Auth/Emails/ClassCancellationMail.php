<?php

namespace Modules\Auth\Emails;

use App\Models\TeacherGroup;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ClassCancellationMail extends Mailable
{
    use Queueable, SerializesModels;
    public $class;
    public $student;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(TeacherGroup $class, User $student)
    {
        $this->class = $class;
        $this->student = $student;
        $this->reason = $class->cancellation_reason;
    }


    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject(__('ms_lang.class_cancellation_subject', ['title' => $this->class->title]))
                    ->view('auth::emails.class_cancellation')
                    ->with([
                        'class' => $this->class,
                        'student' => $this->student,
                        'reason' => $this->reason,
                    ]);
    }
}
