<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlController;
    use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

    Route::get('/s/{code}', [UrlController::class, 'redirect'])
    ->name('url.redirect');



Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
});
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::middleware(['auth','role:Admin,Member,Sales,Manager'])->group(function () {
    Route::resource('urls', UrlController::class);
});

 

    // Only SuperAdmin
    Route::middleware('role:SuperAdmin')->group(function () {

        Route::resource('companies', CompanyController::class);

        Route::get('/users', [UserController::class, 'index'])->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');

        Route::post('/users/store', [UserController::class, 'store'])->name('users.store');

    });
    

    Route::middleware(['auth','role:Admin'])->group(function () {

    Route::get('/members', [UserController::class,'members'])
            ->name('members.index');

    Route::get('/members/create', [UserController::class,'createMember'])
            ->name('members.create');

    Route::post('/members/store', [UserController::class,'storeMember'])
            ->name('members.store');

});
    

});

require __DIR__.'/auth.php';