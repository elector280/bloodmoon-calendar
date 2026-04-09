<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class BookingConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function content(): Content
    {
        return new Content(markdown: 'emails.bookings.confirmed');
    }

    public function attachments(): array
    {
        // Creamos el formato de fecha para el archivo .ics
        $date = str_replace('-', '', $booking_date = $this->booking->reservation_date);
        $time = str_replace(':', '', $this->booking->reservation_time) . '00';
        
        // Contenido del archivo de calendario
        $icsContent = "BEGIN:VCALENDAR\nVERSION:2.0\nBEGIN:VEVENT\n";
        $icsContent .= "DTSTART:{$date}T{$time}\n";
        $icsContent .= "DTEND:{$date}T" . ($time + 10000) . "\n";
        $icsContent .= "SUMMARY:Reserva en " . config('app.name') . "\n";
        $icsContent .= "DESCRIPTION:Tu cita confirmada\n";
        $icsContent .= "END:VEVENT\nEND:VCALENDAR";

        return [
            Attachment::fromData(fn () => $icsContent, 'reserva.ics')
                ->withMime('text/calendar'),
        ];
    }
}