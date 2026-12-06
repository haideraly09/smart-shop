<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;

class LowStockReport extends Mailable
{
    public function __construct(public Collection $products)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Low stock report: ' . $this->products->count() . ' products',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.low-stock',
        );
    }
}