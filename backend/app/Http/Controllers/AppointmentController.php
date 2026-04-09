<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // app/Http/Controllers/AppointmentController.php

public function index()
{
    // Obtenemos de la DB pero renombramos para Vue
    return Appointment::orderBy('appointment_time', 'asc')->get()->map(function($appt) {
        return [
            'id'      => $appt->id,
            'patient' => $appt->patient_name, // De 'patient_name' a 'patient'
            'type'    => $appt->specialty,    // De 'specialty' a 'type'
            'status'  => $appt->status,
            'time'    => $appt->appointment_time->toIso8601String(), // Formato ISO para JS
        ];
    });
}
}