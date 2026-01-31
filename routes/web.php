<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VideoRequestController;


Route::get('/', function () {
    return view('auth.login');
});

//Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login-process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

//Dashboard
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->role->name === 'admin'
            ? redirect()->route('admin-dashboard')
            : redirect()->route('customer-dashboard');
    });

    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin-dashboard')->middleware('admin');

    Route::get('/customer/dashboard', [DashboardController::class, 'customerDashboard'])->name('customer-dashboard');
});

//Admin
Route::middleware(['auth','admin'])->group(function () {

    //User
    Route::get('/admin/users', [UserController::class, 'index'])->name('index-user');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('create-user');
    Route::post('/admin/users/store', [UserController::class, 'store'])->name('store-user');
    Route::get('/admin/users/edit/{id}', [UserController::class, 'edit'])->name('edit-user');
    Route::put('/admin/users/update/{id}', [UserController::class, 'update'])->name('update-user');
    Route::delete('/admin/users/delete/{id}', [UserController::class, 'destroy'])->name('delete-user');

    //Video
    Route::get('/admin/videos', [VideoController::class, 'index'])->name('index-video');
    Route::get('/admin/videos/create', [VideoController::class, 'create'])->name('create-video');
    Route::post('/admin/videos/store', [VideoController::class, 'store'])->name('store-video');
    Route::get('/admin/videos/edit/{id}', [VideoController::class, 'edit'])->name('edit-video');
    Route::put('/admin/videos/update/{id}', [VideoController::class, 'update'])->name('update-video');
    Route::delete('/admin/videos/delete/{id}', [VideoController::class, 'destroy'])->name('delete-video');

    //Video permission approval
    Route::get('/admin/video-requests', [VideoRequestController::class, 'index'])->name('index-video-request');
    Route::post('/admin/video-requests/approve/{id}', [VideoRequestController::class, 'approve'])->name('approve-video-request');
    Route::post('/admin/video-requests/reject/{id}', [VideoRequestController::class, 'reject'])->name('reject-video-request');
});

//Customer
Route::middleware('auth')->group(function () {

    Route::get('/customer/videos', [VideoRequestController::class, 'availableVideos'])->name('customer-video-list');
    Route::post('/customer/videos/request/{id}', [VideoRequestController::class, 'requestAccess'])->name('request-video');
    Route::get('/customer/my-videos', [VideoRequestController::class, 'accessibleVideos'])->name('customer-accessible-videos');
    Route::get('/customer/watch/{id}', [VideoController::class, 'watch'])->name('watch-video');
    Route::get('/customer/my-request', [VideoRequestController::class, 'myRequests'])->name('customer-request-list');
});


