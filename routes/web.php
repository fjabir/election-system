<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NominationController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/nominate', [NominationController::class, 'create'])->name('nominations.create');
    Route::post('/nominate', [NominationController::class, 'store'])->name('nominations.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/vote', [VoteController::class, 'showForm'])->name('vote.form');
    Route::post('/vote', [VoteController::class, 'submitVotes'])->name('vote.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/vote', [VoteController::class, 'showForm'])->name('votes.create');
    Route::post('/vote', [VoteController::class, 'submitVotes'])->name('votes.store');
});

Route::get('/results', [VoteController::class, 'results'])->name('votes.results');

Route::resource('users', UserController::class)->middleware(['auth']);

Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return '✅ All caches cleared';
});

Route::get('/view-pdf/{filename}', function ($filename) {
    $path = storage_path('app/public/nominations/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $filename . '"'
    ]);
})->name('view.pdf');