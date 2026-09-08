<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class BankTransferReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Nuevo comprobante de transferencia - {$this->order->order_number}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.bank-transfer-receipt');
    }

    public function attachments(): array
    {
        if (! $this->order->receipt_path || ! Storage::disk('local')->exists($this->order->receipt_path)) {
            return [];
        }

        $originalName = basename($this->order->receipt_original_name ?: 'comprobante');
        $mimeType = Storage::disk('local')->mimeType($this->order->receipt_path) ?: 'application/octet-stream';

        return [
            Attachment::fromStorageDisk('local', $this->order->receipt_path)
                ->as($originalName)
                ->withMime($mimeType),
        ];
    }
}
