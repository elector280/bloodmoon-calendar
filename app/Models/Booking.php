<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    // Esto es lo que faltaba: la lista de columnas permitidas
    protected $fillable = [
        'user_id',
        'reservation_date',
        'reservation_time',
        'status',
    ];

    /**
     * Relación inversa: Una reserva pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}