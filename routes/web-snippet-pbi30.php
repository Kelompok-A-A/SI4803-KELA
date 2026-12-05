// 1) Tambahkan di bagian atas routes/web.php, bersama use lainnya:
use App\Http\Controllers\LeaderTrackRecordController;

// 2) Tambahkan SATU baris route di dalam grup "Community Leader dashboard" yang sudah ada
//    (grup dengan prefix 'leader' dan name 'leader.'), di bawah route morphogenetic:
Route::get('/track-record', [LeaderTrackRecordController::class, 'index'])->name('track-record');

// Hasil akhir grupnya:
// Route::middleware(['auth', 'role:leader'])
//     ->prefix('leader')
//     ->name('leader.')
//     ->group(function () {
//         Route::get('/dashboard', [CommunityLeaderDashboardController::class, 'index'])->name('dashboard');
//         Route::get('/morphogenetic', [CommunityLeaderMorphogeneticController::class, 'index'])->name('morphogenetic');
//         Route::get('/track-record', [LeaderTrackRecordController::class, 'index'])->name('track-record');
//     });
//
// URL: /leader/track-record   Nama route: leader.track-record
//
// 3) Tambahkan tautan ke halaman ini di dashboard leader / menu navigasi, contoh:
//    <a href="{{ route('leader.track-record') }}">Rekam Jejak Spasial-Temporal</a>
