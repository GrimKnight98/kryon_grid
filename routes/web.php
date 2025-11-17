<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

//PANEL ADMINISTRADORES
Route::middleware(['auth', 'verified', 'user_type:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        //rutas a las que solo admin tiene acceso
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        // ruta a otra vista directamente
        Route::get('/dashboard', function () {
            return view('admin_panel.dashboard',[
                'users' => User::count()

            ]);
        })->name('dashboard');

});

//PANEL CUSTOMERS

Route::middleware(['auth', 'verified', 'user_type:customer'])
    ->prefix('launcher')
    ->name('launcher.')
    ->group(function () {
        Route::get('/dashboard', function(){
            return view('launcher.index');
        })->name('dashboard');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
