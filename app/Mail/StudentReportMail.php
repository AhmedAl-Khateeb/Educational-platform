<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StudentReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $student, $homeworks, $tests;

    public function __construct($student, $homeworks, $tests)
    {
        $this->student = $student;
        $this->homeworks = $homeworks;
        $this->tests = $tests;
    }

    public function build()
    {
        return $this->subject('تقرير الطالب')
            ->markdown('emails.student_report');
    }
}
