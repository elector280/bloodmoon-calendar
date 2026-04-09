<x-mail::message>
# ¡Reserva Confirmada! ✨

Hola **{{ $booking->user->name }}**, tu reserva ha sido procesada con éxito.

**Detalles de la cita:**
- **Fecha:** {{ $booking->reservation_date }}
- **Hora:** {{ $booking->reservation_time }}

Te adjuntamos un archivo de calendario para que lo agregues a tu agenda con un solo clic.

<x-mail::button :url="route('bookings.index')">
Ver mis reservas
</x-mail::button>

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>