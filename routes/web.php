<?php

use App\Http\Controllers\RegionRankingController;
use App\Http\Controllers\AiMappingController;
use App\Http\Controllers\AchievementMapController;
use App\Http\Controllers\Admin\EventClassificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommunityLeaderDashboardController;
use App\Http\Controllers\CommunityLeaderMorphogeneticController;
use App\Http\Controllers\EventChronologyController;
use App\Http\Controllers\EventRecordController;
use App\Http\Controllers\EventVerificationController;
use App\Http\Controllers\MapComparisonController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegionAssignmentController;
use App\Http\Controllers\SocialDynamicsController;
use App\Http\Controllers\SocialGroupController;
use App\Http\Controllers\LeaderTrackRecordController;
use App\Http\Controllers\TrendReportController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/social-dashboard', [SocialDynamicsController::class, 'dashboard'])->name('social.dashboard');
    Route::post('/activities', [SocialDynamicsController::class, 'store'])->name('activities.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [AdminController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');

        Route::resource('event-classifications', EventClassificationController::class)
            ->except(['show']);
    });

// Community Leader dashboard
Route::middleware(['auth', 'role:leader'])
    ->prefix('leader')
    ->name('leader.')
    ->group(function () {
        Route::get('/dashboard', [CommunityLeaderDashboardController::class, 'index'])->name('dashboard');
        Route::get('/morphogenetic', [CommunityLeaderMorphogeneticController::class, 'index'])->name('morphogenetic');
        Route::get('/track-record', [LeaderTrackRecordController::class, 'index'])->name('track-record');

        // PBI 19 - Laporan Tren Kegiatan
        Route::get('/trend-report', [TrendReportController::class, 'index'])
            ->name('trend-report.index');

        Route::get('/trend-report/pdf', [TrendReportController::class, 'downloadPdf'])
            ->name('trend-report.pdf');

        Route::get('/trend-report/excel', [TrendReportController::class, 'downloadExcel'])
            ->name('trend-report.excel');
    });

// analyst verification
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/verification')
    ->name('events.verification.')
    ->group(function () {
        Route::get('/', [EventVerificationController::class, 'index'])->name('index');
        Route::get('/{event}', [EventVerificationController::class, 'show'])->name('show');
        Route::patch('/{event}/approve', [EventVerificationController::class, 'approve'])->name('approve');
        Route::patch('/{event}/reject', [EventVerificationController::class, 'reject'])->name('reject');
    });

// analyst region assignments
Route::middleware(['auth', 'role:analyst'])
    ->prefix('region-assignments')
    ->name('region-assignments.')
    ->group(function () {
        Route::get('/', [RegionAssignmentController::class, 'index'])->name('index');
        Route::post('/', [RegionAssignmentController::class, 'store'])->name('store');
        Route::delete('/{assignment}', [RegionAssignmentController::class, 'destroy'])->name('destroy');
    });

    // PBI 11 - Pemetaan AI oleh analyst
Route::middleware(['auth', 'role:analyst'])
    ->prefix('ai-mapping')
    ->name('ai-mapping.')
    ->group(function () {
        Route::get('/', [AiMappingController::class, 'index'])->name('index');
        Route::post('/', [AiMappingController::class, 'analyze'])->middleware('throttle:6,1')->name('analyze');
        Route::get('/{aiMappingDraft}', [AiMappingController::class, 'show'])->name('show');
        Route::post('/{aiMappingDraft}/save', [AiMappingController::class, 'save'])->name('save');
        Route::delete('/{aiMappingDraft}', [AiMappingController::class, 'discard'])->name('discard');
    });

// chronicler event recording
Route::middleware(['auth', 'role:chronicler'])
    ->prefix('events/record')
    ->name('events.record.')
    ->group(function () {
        Route::get('/', [EventRecordController::class, 'index'])->name('index');
        Route::get('/create', [EventRecordController::class, 'create'])->name('create');
        Route::post('/', [EventRecordController::class, 'store'])->name('store');
        Route::get('/{event}', [EventRecordController::class, 'show'])->whereNumber('event')->name('show');
        Route::get('/{event}/edit', [EventRecordController::class, 'edit'])->whereNumber('event')->name('edit');
        Route::put('/{event}', [EventRecordController::class, 'update'])->whereNumber('event')->name('update');
        Route::delete('/{event}', [EventRecordController::class, 'destroy'])->whereNumber('event')->name('destroy');
    });

// PBI 5 - Profil kelompok sosial oleh Community Chronicler
Route::middleware(['auth', 'role:chronicler'])
    ->group(function () {
        Route::resource('social-groups', SocialGroupController::class)
            ->parameters(['social-groups' => 'socialGroup']);
    });

// analyst chronology
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/chronology')
    ->name('events.chronology.')
    ->group(function () {
        Route::get('/', [EventChronologyController::class, 'index'])->name('index');
    });

// analyst social dynamics
Route::middleware(['auth', 'role:analyst'])
    ->prefix('social-dynamics')
    ->name('social-dynamics.')
    ->group(function () {
        Route::get('/', [SocialDynamicsController::class, 'index'])->name('index');
        Route::post('/actors', [SocialDynamicsController::class, 'storeActor'])->name('actors.store');
        Route::patch('/actors/{actor}', [SocialDynamicsController::class, 'updateActor'])->name('actors.update');
        Route::delete('/actors/{actor}', [SocialDynamicsController::class, 'destroyActor'])->name('actors.destroy');
        Route::post('/actors/{actor}/events', [SocialDynamicsController::class, 'attachEvent'])->name('actors.events.attach');
        Route::post('/relationships', [SocialDynamicsController::class, 'storeRelationship'])->name('relationships.store');
        Route::get('/network-data', [SocialDynamicsController::class, 'networkData'])->name('network-data');
        Route::get('/temporal-analysis', [SocialDynamicsController::class, 'temporalAnalysis'])->name('temporal-analysis');
    });

// PBI #10 - Perbandingan peta multi-temporal oleh Spatial Temporal Analyst
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/map-comparison')
    ->name('events.map-comparison.')
    ->group(function () {
        Route::get('/', [MapComparisonController::class, 'index'])->name('index');
    });

// PBI #17 dan 18
Route::middleware(['auth', 'role:leader'])
    ->prefix('leader')
    ->name('leader.')
    ->group(function () {
        Route::get('/achievement-map', [AchievementMapController::class, 'index'])->name('achievement-map.index');
        Route::get('/region-ranking', [RegionRankingController::class, 'index'])->name('region-ranking.index');
    });

require __DIR__.'/auth.php';