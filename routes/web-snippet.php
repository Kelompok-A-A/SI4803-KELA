// chronicler event recording
// GANTI blok "chronicler event recording" yang lama dengan blok ini.
// Urutan penting: '/create' harus di atas '/{event}'.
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
