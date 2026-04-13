<?php

namespace App\Mail\Order;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Confirmed extends Mailable
{
    use Queueable, SerializesModels;

   
    public function __construct(
        protected \App\Models\Order $order
    )
    {}
    public function envelope( ): Envelope
    {
        return new Envelope(
            from: new Address('john.doe@example.com', 'qollab quvvatlash'),
            subject: 'Order Confirmed',
        );
        
    }

    public function content(): Content
    {
        return new Content(
            view: 'Order.Confirmed'
        );
    }
}
