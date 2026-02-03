<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PreviousTestsController;
use App\Http\Controllers\ScanController;

/*
|--------------------------------------------------------------------------
| Welcome (Landing Page)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/home');
    }
    return view('welcome'); 
})->name('welcome');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); 
})->name('logout');
Route::view('/how-it-works', 'pages.how-it-works');
// Route::get('/tests', [PreviousTestsController::class, 'index'])->name('pages.previous-tests');

 
Route::middleware(['auth'])->group(function () {
    // صفحة الاختبارات السابقة
    Route::get('/tests', [PreviousTestsController::class, 'index'])
         ->name('pages.previous-tests');
    
    // حفظ اختبار جديد
    Route::post('/tests/store', [PreviousTestsController::class, 'store'])
         ->name('tests.store');
    
    // حذف اختبار
    Route::delete('/tests/{id}', [PreviousTestsController::class, 'destroy'])
         ->name('tests.destroy');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
Route::get('/scan', function () {
    return view('pages.scan');
})->name('scan');

/*
|--------------------------------------------------------------------------
| Language Switch
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');


/*
|--------------------------------------------------------------------------
| Home (Protected)
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    return view('home');
})->middleware('auth')->name('home');
