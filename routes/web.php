<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SeriesController;
use App\Http\Controllers\Admin\SeasonController;
use App\Http\Controllers\Admin\EpisodeController;

// USER CONTROLLERS
use App\Http\Controllers\User\UserPlanController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\MovieController as UserMovieController;
use App\Http\Controllers\User\ReviewController as UserReviewController;

/*
|--------------------------------------------------------------------------
| Public & Legal Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/privacy', 'legal.privacy')->name('privacy');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {
    // Login
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login-user', 'login')->name('login.post');
    Route::post('/logout', 'logout')->name('logout');

    // Registration
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register-user', 'register')->name('register.post');

    // OTP Verification
    Route::get('/verify-otp', 'showOtpForm')->name('otp.verify');
    Route::post('/verify-otp', 'verifyOtp');
    Route::get('/resend-otp', 'resendOtp')->name('otp.resend');

    // Password Reset
    Route::get('/forgot-password', function () {
        return view('auth.forgot');
    })->name('password.request');
    Route::post('/reset-password-basic', 'resetPasswordBasic')->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected by 'admin' middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware('admin')->name('admin.')->group(function () {
    
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('movies', MovieController::class);
    Route::resource('plans', AdminPlanController::class);
});

/*
|--------------------------------------------------------------------------
| User Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/

Route::prefix('user')->middleware('user')->group(function () {

    // Profile 
    Route::get('/profile', function () {
        return view('user.profile');
    })->name('user.profile');

    // Plans & Payments 
    Route::get('/plans', [UserPlanController::class, 'index'])->name('plans');
    Route::post('/select-plan', [UserPlanController::class, 'selectPlan'])->name('select.plan');

    Route::get('/payment/{id}', [PaymentController::class, 'show'])->name('payment.page');
    Route::post('/payment/success/{id}', [PaymentController::class, 'success'])->name('payment.success');

    /*
    |--------------------------------------------------------------------------
    | Subscription Protected Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('check.subscription')->group(function () {
        
        Route::get('/home', [HomeController::class, 'index'])->name('user.home');
        
        // Movie Interactions
        Route::controller(UserMovieController::class)->group(function () {
            Route::get('/search', 'search')->name('movie.search');
            Route::get('/my-list', 'myList')->name('my.list');
            Route::get('/movie/{id}', 'show')->name('movie.show');
            Route::get('/player/{id}', 'player')->name('movie.player');
            
            Route::post('/add-to-list/{id}', 'addToList')->name('add.to.list');
            Route::post('/remove-from-list/{id}', 'removeFromList')->name('remove.from.list');
            Route::post('/save-progress', 'saveProgress')->name('save.progress');
        });

        // Progress API
        Route::get('/get-progress/{id}', function($id) {
            $data = \App\Models\WatchHistory::where('user_id', auth()->id())
                ->where('movie_id', $id)
                ->first();

            return response()->json([
                'progress' => $data->progress ?? 0
            ]);
        })->name('movie.progress');
    });
});


Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews');

    Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('admin.reviews.delete');

});

// USER routes
Route::middleware('auth')->group(function () {
    Route::post('/movies/{movie}/review', [UserReviewController::class, 'store'])
        ->name('review.store');
});

Route::prefix('admin')->middleware(['auth','admin'])->group(function () {

    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');

    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('admin.users.show');

    Route::post('/users/{id}/toggle', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle');

});


Route::prefix('admin')->middleware(['auth','admin'])->group(function () {

    Route::get('/series', [SeriesController::class, 'index'])->name('admin.series.index');
    Route::get('/series/create', [SeriesController::class, 'create'])->name('admin.series.create');
    Route::post('/series/store', [SeriesController::class, 'store'])->name('admin.series.store');
    Route::get('/series/{id}', [SeriesController::class, 'show'])->name('admin.series.show');

    Route::get('/series/{id}/edit', [SeriesController::class, 'edit'])->name('admin.series.edit');
    Route::put('/series/{id}', [SeriesController::class, 'update'])->name('admin.series.update');
    Route::delete('/series/{id}', [SeriesController::class, 'destroy'])->name('admin.series.delete');

    Route::post('/season/store', [SeasonController::class, 'store'])->name('admin.season.store');
    Route::put('/season/{id}', [SeasonController::class, 'update'])->name('admin.season.update');
    Route::delete('/season/{id}', [SeasonController::class, 'destroy'])->name('admin.season.delete');

    Route::post('/episode/store', [EpisodeController::class, 'store'])->name('admin.episode.store');
    Route::put('/episode/{id}', [EpisodeController::class, 'update'])->name('admin.episode.update');
    Route::delete('/episode/{id}', [EpisodeController::class, 'destroy'])->name('admin.episode.delete');
});