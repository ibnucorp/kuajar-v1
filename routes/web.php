<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing.index');
})->name('home');


/* Creates resources URLs.
index   : students.index
create  : students.create
store   : students.store
edit    : students.edit
update  : students.update
destroy : students.destroy
*/
// Route::resource('students', StudentController::class);

Route::view('dashboard', 'dashboard.index')
    ->middleware('auth')
    ->name('dashboard');

// REGISTER
Route::view('register', 'auth.register')
    ->middleware('guest')
    ->name('register');

Route::post('register', Register::class)
    ->middleware('guest');

// LOGIN
Route::view('login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::post('login', Login::class)
    ->middleware('guest');

// LOGOUT
Route::post('logout', Logout::class)
->middleware('auth')
->name('logout');