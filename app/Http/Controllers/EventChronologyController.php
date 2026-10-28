<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventChronologyController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'klasifikasi' => ['nullable', 'integer'],
            'wilayah' => ['nullable', 'integer'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'urutan' => ['nullable', 'in:asc,desc'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $urutan = $request->query('urutan', 'asc');

        $events = Event::query()
            ->approved()
            ->with(['classification', 'region', 'recorder'])
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->q.'%'))
            ->when($request->filled('klasifikasi'), fn ($q) => $q->where('event_classification_id', $request->klasifikasi))
            ->when($request->filled('wilayah'), fn ($q) => $q->where('region_id', $request->wilayah))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('occurred_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('occurred_at', '<=', $request->sampai))
            ->orderBy('occurred_at', $urutan)
            ->orderBy('id', $urutan)
            ->paginate(15)
            ->withQueryString();

        return view('events.chronology.index', [
            'events' => $events,
            'urutan' => $urutan,
            'klasifikasiList' => EventClassification::orderBy('name')->get(),
            'wilayahList' => Region::orderBy('name')->get(),
        ]);
    }
}