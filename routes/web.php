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
use App\Http\Controllers\EventRecordController;
use App\Http\Controllers\ScrapedArticleController;
use App\Http\Controllers\SocialDynamicsController;
use App\Http\Controllers\SocialGroupController;
use App\Http\Controllers\LeaderTrackRecordController;
use App\Http\Controllers\NetworkSnapshotController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/social-dashboard', [SocialDynamicsController::class, 'dashboard'])
        ->name('social.dashboard');

    Route::post('/activities', [SocialDynamicsController::class, 'store'])
        ->name('activities.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [AdminController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])
            ->name('users.role.update');

        Route::delete('/users/{user}', [AdminController::class, 'destroy'])
            ->name('users.destroy');

        Route::resource('event-classifications', EventClassificationController::class)
            ->except(['show']);
    });

// Community Leader dashboard
Route::middleware(['auth', 'role:leader'])
    ->prefix('leader')
    ->name('leader.')
    ->group(function () {
        Route::get('/dashboard', [CommunityLeaderDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/morphogenetic', [CommunityLeaderMorphogeneticController::class, 'index'])
            ->name('morphogenetic');

        Route::get('/track-record', [LeaderTrackRecordController::class, 'index'])
            ->name('track-record');
    });

// Analyst verification
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/verification')
    ->name('events.verification.')
    ->group(function () {
        Route::get('/', [EventVerificationController::class, 'index'])
            ->name('index');

        Route::get('/{event}', [EventVerificationController::class, 'show'])
            ->name('show');

        Route::patch('/{event}/approve', [EventVerificationController::class, 'approve'])
            ->name('approve');

        Route::patch('/{event}/reject', [EventVerificationController::class, 'reject'])
            ->name('reject');
    });

// Analyst region assignments
Route::middleware(['auth', 'role:analyst'])
    ->prefix('region-assignments')
    ->name('region-assignments.')
    ->group(function () {
        Route::get('/', [RegionAssignmentController::class, 'index'])
            ->name('index');

        Route::post('/', [RegionAssignmentController::class, 'store'])
            ->name('store');

        Route::delete('/{assignment}', [RegionAssignmentController::class, 'destroy'])
            ->name('destroy');
    });

// PBI 11 - Pemetaan AI oleh Analyst
Route::middleware(['auth', 'role:analyst'])
    ->prefix('ai-mapping')
    ->name('ai-mapping.')
    ->group(function () {
        Route::get('/', [AiMappingController::class, 'index'])
            ->name('index');

        Route::post('/', [AiMappingController::class, 'analyze'])
            ->middleware('throttle:6,1')
            ->name('analyze');

        Route::get('/{aiMappingDraft}', [AiMappingController::class, 'show'])
            ->name('show');

        Route::post('/{aiMappingDraft}/save', [AiMappingController::class, 'save'])
            ->name('save');

        Route::delete('/{aiMappingDraft}', [AiMappingController::class, 'discard'])
            ->name('discard');
    });

// Chronicler event recording
Route::middleware(['auth', 'role:chronicler'])
    ->prefix('events/record')
    ->name('events.record.')
    ->group(function () {
        Route::get('/', [EventRecordController::class, 'index'])
            ->name('index');

        Route::get('/create', [EventRecordController::class, 'create'])
            ->name('create');

        Route::post('/', [EventRecordController::class, 'store'])
            ->name('store');

        Route::get('/{event}', [EventRecordController::class, 'show'])
            ->whereNumber('event')
            ->name('show');

        Route::get('/{event}/edit', [EventRecordController::class, 'edit'])
            ->whereNumber('event')
            ->name('edit');

        Route::put('/{event}', [EventRecordController::class, 'update'])
            ->whereNumber('event')
            ->name('update');

        Route::delete('/{event}', [EventRecordController::class, 'destroy'])
            ->whereNumber('event')
            ->name('destroy');
    });

// PBI 5 - Profil kelompok sosial oleh Community Chronicler
Route::middleware(['auth', 'role:chronicler'])
    ->group(function () {
        Route::resource('social-groups', SocialGroupController::class)
            ->parameters(['social-groups' => 'socialGroup']);
    });

// Analyst chronology
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/chronology')
    ->name('events.chronology.')
    ->group(function () {
        Route::get('/', [EventChronologyController::class, 'index'])
            ->name('index');
    });

// PBI 14 - Social Dynamics Intelligence System
Route::middleware(['auth', 'role:analyst'])
    ->prefix('social-dynamics')
    ->name('social-dynamics.')
    ->group(function () {
        // Halaman utama
        Route::get('/', [SocialDynamicsController::class, 'index'])
            ->name('index');

        // Pengelolaan aktor sosial
        Route::post('/actors', [SocialDynamicsController::class, 'storeActor'])
            ->name('actors.store');

        Route::patch('/actors/{actor}', [SocialDynamicsController::class, 'updateActor'])
            ->name('actors.update');

        Route::delete('/actors/{actor}', [SocialDynamicsController::class, 'destroyActor'])
            ->name('actors.destroy');

        Route::post('/actors/{actor}/events', [SocialDynamicsController::class, 'attachEvent'])
            ->name('actors.events.attach');

        // Pengelolaan hubungan sosial
        Route::post('/relationships', [SocialDynamicsController::class, 'storeRelationship'])
            ->name('relationships.store');

        Route::patch(
            '/relationships/{relationship}/status',
            [SocialDynamicsController::class, 'updateRelationshipStatus']
        )->name('relationships.status.update');

        Route::get(
            '/relationships/{relationship}/history',
            [SocialDynamicsController::class, 'relationshipHistory']
        )->name('relationships.history');

        // Visualisasi jaringan sosial
        Route::get('/network-data', [SocialDynamicsController::class, 'networkData'])
            ->name('network-data');

        // Analisis temporal
        Route::get('/temporal-analysis', [SocialDynamicsController::class, 'temporalAnalysis'])
            ->name('temporal-analysis');

        // Historical Network Snapshot
        Route::get('/snapshots', [NetworkSnapshotController::class, 'index'])
            ->name('snapshots.index');

        Route::get('/snapshots/create', [NetworkSnapshotController::class, 'create'])
            ->name('snapshots.create');

        Route::post('/snapshots', [NetworkSnapshotController::class, 'store'])
            ->name('snapshots.store');

        Route::get('/snapshots/compare', [NetworkSnapshotController::class, 'compare'])
            ->name('snapshots.compare');

        Route::get('/snapshots/{snapshot}', [NetworkSnapshotController::class, 'show'])
            ->whereNumber('snapshot')
            ->name('snapshots.show');

        Route::delete('/snapshots/{snapshot}', [NetworkSnapshotController::class, 'destroy'])
            ->whereNumber('snapshot')
            ->name('snapshots.destroy');
    });

// PBI 10 - Perbandingan peta multi-temporal
Route::middleware(['auth', 'role:analyst'])
    ->prefix('events/map-comparison')
    ->name('events.map-comparison.')
    ->group(function () {
        Route::get('/', [MapComparisonController::class, 'index'])
            ->name('index');
    });

// PBI 17 dan 18
Route::middleware(['auth', 'role:leader'])
    ->prefix('leader')
    ->name('leader.')
    ->group(function () {
        Route::get('/achievement-map', [AchievementMapController::class, 'index'])
            ->name('achievement-map.index');

        Route::get('/region-ranking', [RegionRankingController::class, 'index'])
            ->name('region-ranking.index');
    });

require __DIR__.'/auth.php';
