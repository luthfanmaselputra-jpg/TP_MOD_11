
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;

Route::get('/', [BiodataController::class, 'index']);

Route::post('/simpan', [BiodataController::class, 'simpan']);

Route::get('/hasil', [BiodataController::class, 'hasil']);
