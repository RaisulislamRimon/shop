<?php

namespace App\Mail;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmation extends Mailable
{
    use SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order '.$this->order->displayNumber().' confirmed',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.orders.confirmation',
        );
    }

    public function attachments(): array
    {
        $filename = 'invoice-'.($this->order->order_number ?: 'order-'.$this->order->getKey()).'.pdf';

        return [
            Attachment::fromData(
                fn () => Pdf::loadView('invoices.order', ['order' => $this->order])->output(),
                $filename,
            )->withMime('application/pdf'),
        ];
    }
}
