<?php

namespace App\Listeners;

use App\Events\StudentCreated;
use App\Notifications\StudentCreatedNotification;

class SendStudentCreatedEmail
{
    /**
     * Handle the event.
     */
    public function handle(StudentCreated $event): void
    {
        $event->student->user->notify(
            new StudentCreatedNotification($event->student)
        );
    }
}