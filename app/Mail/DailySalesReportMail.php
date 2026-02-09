<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailySalesReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Collection $orders) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Daily Sales Report') . ': ' . now()->toDateString(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.daily_sales',
        );
    }
}
