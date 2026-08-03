<?php

namespace App\Notifications;

use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $student;

    public function __construct(Student $student)
    {
        $this->student = $student;
    }

    public function via(object $notifiable): array
    {
        return [
            'mail',
            'database'
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Student Created')
            ->line('A new student has been added.')
            ->line('Student Name: ' . $this->student->name);
    }


   public function toArray(object $notifiable): array
{
    return [
        'student_id' => $this->student->id,
        'student_name' => $this->student->name,
        'message' => 'A new student has been added.',
    ];
}
}