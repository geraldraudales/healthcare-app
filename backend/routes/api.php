<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;

// ✅ Una sola ruta — usa el controller que mapea correctamente los datos
Route::get('/schedule/daily', [AppointmentController::class, 'index'])
    ->name('api.schedule.daily');
