<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Model Mail
 */
class Mail
{
    public function sendConfirmationEmail(
        $email,
        $start,
        $destination,
        $pick_up_time,
        $total_price
    ): void
    {
        $subject = "Booking Confirmation";
        $message = "Hello!\n\nYour booking has been successfully confirmed!\n\n";
        $message .= "Route: $start → $destination\n";
        $message .= "Pick-up time: $pick_up_time\n";
        $message .= "Total price: $total_price\n\n";
        $message .= "Thank you for using our service!\n";

        if (mail($email, $subject, $message)) {
            echo "<p>Confirmation has been sent to your email: $email</p>";
        } else {
            echo "<p>Failed to send confirmation to email: $email</p>";
        }
    }
}