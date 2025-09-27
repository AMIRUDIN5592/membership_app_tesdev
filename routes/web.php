<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\SocialLoginController;
use Illuminate\Support\Facades\Route;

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
    // redirect to login page
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Membership routes
    Route::get('/membership/select', [MembershipController::class, 'select'])->name('membership.select');
    Route::post('/membership/choose', [MembershipController::class, 'choose'])->name('membership.choose');
    Route::get('/membership/upgrade', [MembershipController::class, 'upgrade'])->name('membership.upgrade');

    // Content routes with membership access control
    Route::middleware('membership.access')->group(function () {
        Route::resource('articles', ArticleController::class)->only(['index', 'show']);
        Route::resource('videos', VideoController::class)->only(['index', 'show']);
    });
});

require __DIR__.'/auth.php';

Auth::routes();

// Social Login Routes
Route::get('auth/google', [SocialLoginController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::get('auth/facebook', [SocialLoginController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback'])->name('auth.facebook.callback');

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// buat /home redirect ke /dashboard
Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home');
