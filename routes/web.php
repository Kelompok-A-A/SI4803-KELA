<?php

use App\Http\Controllers\EventChronologyController;
use App\Http\Controllers\Admin\EventClassificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventVerificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegionAssignmentController;
use App\Http\Controllers\EventRecordController;
use App\Http\Controllers\SocialGroupController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PBI #5 - CRUD Profil Kelompok Sosial
    Route::resource('social-groups', SocialGroupController::class)
        ->parameters(['social-groups' => 'socialGroup']);
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [AdminController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');

        // PBI #7 - Master data klasifikasi event (CRUD Admin)
        Route::resource('event-classifications', EventClassificationController::class)
            ->except(['show']);
    });

// Melihat master klasifikasi event oleh Community Chronicler
Route::middleware(['auth', 'role:chronicler'])
    ->prefix('event-classifications')
    ->name('event-classifications.')
    ->group(function () {
        Route::get('/', [EventClassificationController::class, 'index'])
            ->name('index');
    });

// PBI #8 - Verifikasi event oleh Spatial Temporal Analyst
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/verification')
    ->name('events.verification.')
    ->group(function () {
        Route::get('/', [EventVerificationController::class, 'index'])->name('index');
        Route::get('/{event}', [EventVerificationController::class, 'show'])->name('show');
        Route::patch('/{event}/approve', [EventVerificationController::class, 'approve'])->name('approve');
        Route::patch('/{event}/reject', [EventVerificationController::class, 'reject'])->name('reject');
    });

// PBI #3 - Penugasan pencatat ke wilayah oleh Spatial Temporal Analyst
Route::middleware(['auth', 'role:analyst'])
    ->prefix('region-assignments')
    ->name('region-assignments.')
    ->group(function () {
        Route::get('/', [RegionAssignmentController::class, 'index'])->name('index');
        Route::post('/', [RegionAssignmentController::class, 'store'])->name('store');
        Route::delete('/{assignment}', [RegionAssignmentController::class, 'destroy'])->name('destroy');
    });

// Pencatatan event sosial oleh Community Chronicler
Route::middleware(['auth', 'role:chronicler'])
    ->prefix('events/record')
    ->name('events.record.')
    ->group(function () {
        Route::get('/', [EventRecordController::class, 'index'])->name('index');
        Route::get('/create', [EventRecordController::class, 'create'])->name('create');
        Route::post('/', [EventRecordController::class, 'store'])->name('store');
    });

// PBI #9 - Data kronologis kejadian oleh Spatial Temporal Analyst
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/chronology')
    ->name('events.chronology.')
    ->group(function () {
        Route::get('/', [EventChronologyController::class, 'index'])->name('index');
    });

require __DIR__.'/auth.php';
