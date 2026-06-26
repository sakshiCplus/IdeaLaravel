<?php

declare(strict_types=1);

use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

// Route::get('/', fn() => view('welcome'));

Route::redirect('/', '/ideas');

Route::middleware('auth')->group(function () {
  Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas.index');
  Route::post('/ideas/store', [IdeaController::class, 'store'])->name('ideas.store');
  Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile/upate', [ProfileController::class, 'update'])->name('profile.update');
  Route::can('work-with', 'idea')->group(function () {
    Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->name('ideas.show');
    Route::post('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('ideas.destroy');
    Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit'])->name('ideas.edit');
    Route::patch('/ideas/{idea}/update', [IdeaController::class, 'update'])->name('ideas.update');
    Route::delete('/ideas/{idea}/image', [IdeaController::class, 'destroyImage'])->name('ideas.destroyImage');
  });

    Route::patch('/steps/{step}', [StepController::class, 'update'])->name('step.upddate')->middleware('auth');
  /* *** SessionController *** */
  Route::post('/logout', [SessionsController::class, 'destroy'])->name('logout');
});

Route::middleware('guest')->group(function () {
  Route::get('/register', [RegisteredUserController::class, 'create']);
  Route::post('/register', [RegisteredUserController::class, 'store']);
  Route::get('/login', [SessionsController::class, 'create'])->name('login');
  Route::post('/login', [SessionsController::class, 'store']);
});
Route::get('/trigger-500', function () {
  throw new Exception('This is an intentional internal server error.');
});
