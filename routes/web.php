<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SocialAuthController;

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
    return view('welcome');
});

// Role-based dashboards
Route::get('/admin/dashboard', function () {
    return view('dashboard'); // existing admin-oriented dashboard
});

Route::get('/user/dashboard', function () {
    return view('user.dashboard');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

// Service Detail Page
Route::get('/service/{slug}/{uuid}', function ($slug, $uuid) {
    return view('service.detail', ['uuid' => $uuid, 'slug' => $slug]);
})->name('service.detail');

// Team Members by Role (must be before team detail route to avoid conflict)
Route::get('/team/role/{role}', function ($role) {
    return view('team.by-role', ['role' => $role]);
})->name('team.by-role');

// Team Member Detail Page
Route::get('/team/{slug}/{uuid}', function ($slug, $uuid) {
    return view('team.detail', ['uuid' => $uuid, 'slug' => $slug]);
})->name('team.detail');

// Social Authentication Routes
Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
