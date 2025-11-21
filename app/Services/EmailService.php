<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Mail\ActivityNotification;

class EmailService
{
    /**
     * Send activity notification email to student.
     * $to = email address, $data = array for mailable
     */
    public function sendActivityEmail(?string $to, array $data): void
    {
        if (empty($to)) {
            return; // nothing to do
        }

        Mail::to($to)->queue(new ActivityNotification($data));
    }
}
