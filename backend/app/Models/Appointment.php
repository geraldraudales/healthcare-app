<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // Esto convierte el string de la DB en un objeto Carbon automáticamente
    protected $casts = [
        'appointment_time' => 'datetime',
    ];
}