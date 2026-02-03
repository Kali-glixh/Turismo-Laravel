<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\VacationController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\CommentController;
use App\Models\Reservation;


/*--- Rutas Type --- */
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('types', [TypeController::class, 'index'])->name('types.index');
    Route::get('types/create', [TypeController::class, 'create'])->name('types.create');
    Route::post('types', [TypeController::class, 'store'])->name('types.store');
    Route::get('types/{type}', [TypeController::class, 'show'])->name('types.show');
    Route::get('types/{type}/edit', [TypeController::class, 'edit'])->name('types.edit');
    Route::put('types/{type}', [TypeController::class, 'update'])->name('types.update');
    Route::delete('types/{type}', [TypeController::class, 'destroy'])->name('types.destroy');
});

/*--- Rutas Vacation --- */
Route::get('vacations', [VacationController::class, 'index'])->name('vacations.index');

Route::middleware(['auth', 'role:admin'])->group(function() {
    Route::get('vacations/create', [VacationController::class, 'create'])->name('vacations.create');
    Route::post('vacations', [VacationController::class, 'store'])->name('vacations.store');
    Route::get('vacations/{vacation}/edit', [VacationController::class, 'edit'])->name('vacations.edit');
    Route::put('vacations/{vacation}', [VacationController::class, 'update'])->name('vacations.update');
    Route::delete('vacations/{vacation}', [VacationController::class, 'destroy'])->name('vacations.destroy');
});

Route::get('vacations/{vacation}', [VacationController::class, 'show'])->name('vacations.show');

/*--- Rutas Foto --- */
Route::post('vacations/{vacation}/photos', [PhotoController::class, 'store'])->name('photos.store');
Route::delete('photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

/* --- Rutas Reservation --- */
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('vacations/{vacation}/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('vacations/{vacation}/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('vacations/{vacation}/reservations',[ReservationController::class, 'store'])->name('reservations.store');
    Route::get('my-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/{reservation}/edit', [ReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
    Route::delete('reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

    /*--- Comments ---*/
    Route::post('/vacations/{vacation}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
});



Route::get('/', function () {
    return view('welcome');
});

/*--- Para que aparezcan las reservas en dashboard --- */
Route::get('/dashboard', function () {
    $reservations = Reservation::with('vacation')
        ->where('iduser', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('dashboard', compact('reservations'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
