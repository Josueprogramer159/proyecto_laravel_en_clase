
<?php

use Illuminate\Support\Facades\Route;

// Importar controlador
use App\Http\Controllers\PredioController;

Route::redirect('/', '/predios');

// Rutas de acceso a Predios
Route::resource('predios', PredioController::class);
