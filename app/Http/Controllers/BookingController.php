<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmed;
use Spatie\GoogleCalendar\Event;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Display a listing of the bookings.
     */
    public function index()
    {
        $bookings = Auth::user()->bookings()->orderBy('reservation_date', 'asc')->get();
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create()
    {
        return view('bookings.create');
    }

    /**
     * Store a newly created booking in storage and sync with Google.
     */
    public function store(Request $request)
    {
        // 1. Validaciones
        $validated = $request->validate([
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required'],
        ]);

        // 2. Control de duplicados
        $exists = Booking::where('reservation_date', $validated['reservation_date'])
            ->where('reservation_time', $validated['reservation_time'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['reservation_time' => 'This time slot is already taken.'])
                ->withInput();
        }

        // 3. Guardar en Base de Datos local
        $booking = Auth::user()->bookings()->create([
            'reservation_date' => $validated['reservation_date'],
            'reservation_time' => $validated['reservation_time'],
            'status' => 'confirmed'
        ]);

        // 4. Integración con Google Calendar (Versión forzada)
        try {
            // TRUCO FINAL: Forzamos la carga de la configuración para evitar el error 'null'
            $configPath = config_path('google-calendar.php');
            if (file_exists($configPath)) {
                $manualConfig = include $configPath;
                config(['google-calendar' => $manualConfig]);
            }

            $startTime = Carbon::parse($validated['reservation_date'] . ' ' . $validated['reservation_time']);
            $endTime = (clone $startTime)->addHour();

            $event = new Event;
            $event->name = 'Bloodmoon Ritual: ' . Auth::user()->name;
            $event->description = 'Appointment scheduled via Bloodmoon Calendar System';
            $event->startDateTime = $startTime;
            $event->endDateTime = $endTime;
            
            $event->save();

        } catch (\Exception $e) {
            // Si Google falla, guardamos el error para mostrarlo pero no detenemos el proceso
            session()->flash('error', 'Google Calendar Sync Error: ' . $e->getMessage());
        }

        // 5. Envío de correo (Mailtrap)
        try {
            Mail::to(Auth::user()->email)->send(new BookingConfirmed($booking));
        } catch (\Exception $e) {
            // Si el correo falla, no bloqueamos al usuario
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Appointment successfully created!');
    }
}