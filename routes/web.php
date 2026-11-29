<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard.index');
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


// // REGISTER
// Route::view('register', 'auth.register')
// ->middleware('guest')
// ->name('register');

// Route::post('register', RegisterController::class)
// ->middleware('guest');

// // LOGIN
// Route::view('login', 'auth.login')
// ->middleware('guest')
// ->name('login');
// Route::post('login', LoginController::class)
// ->middleware('guest');
// // LOGOUT
// Route::post('logout', LogoutController::class)
// ->middleware('auth')
// ->name('logout');