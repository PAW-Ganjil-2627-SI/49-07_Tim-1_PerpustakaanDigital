<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/buku');


Route::middleware(['auth'])->group(function () {
    

    Route::resource('buku', BukuController::class)->except(['destroy']);


    Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('buku.destroy');
});

Route::get('/dashboard', function () {
    return redirect('/buku');
})->name('dashboard');

require __DIR__.'/auth.php';