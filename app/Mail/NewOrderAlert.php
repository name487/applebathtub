<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New paid order '.$this->order->number.' - ₹'.number_format($this->order->total));
    }

    public function content(): Content
    {
        $this->order->loadMissing('items');

        return new Content(view: 'emails.new-order-alert');
    }
}
