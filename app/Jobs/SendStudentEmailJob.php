<?php

namespace App\Jobs;

use App\Mail\StudentCreatedMail;
use App\Models\Student;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendStudentEmailJob implements ShouldQueue
{
    use Queueable;

    public $student;

    public function __construct(Student $student)
    {
        $this->student = $student;
    }

    public function handle(): void
    {
        Mail::to($this->student->email)
            ->send(new StudentCreatedMail($this->student));
    }
}