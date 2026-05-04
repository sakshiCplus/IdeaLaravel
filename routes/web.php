<?php

    declare(strict_types=1);

    use App\Http\Controllers\IdeaController;
    use App\Http\Controllers\RegisteredUserController;
    use App\Http\Controllers\SessionsController;
    use Illuminate\Support\Facades\Route;

// Route::get('/', fn() => view('welcome'));

    Route::redirect('/', '/ideas');
    Route::get('/ideas', [IdeaController::class, 'index'])->middleware('auth')->name('ideas.index');
    Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->middleware('auth')->name('ideas.show');
    Route::post('/ideas/{idea}', [IdeaController::class, 'destroy'])->middleware('auth')->name('ideas.destroy');
    Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit'])->middleware('auth')->name('ideas.edit');
    Route::post('/ideas/{idea}/update', [IdeaController::class, 'update'])->middleware('auth')->name('ideas.update');

    Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

    Route::get('/login', [SessionsController::class, 'create'])->name('login')->middleware('guest');
    Route::post('/login', [SessionsController::class, 'store'])->middleware('guest');
    Route::post('/logout', [SessionsController::class, 'destroy'])->middleware('auth');
