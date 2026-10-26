<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventClassification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventClassificationController extends Controller
{
    public function index(): View
    {
        $classifications = EventClassification::query()
            ->withCount('events')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.event-classifications.index', compact('classifications'));
    }

    public function create(): View
    {
        return view('admin.event-classifications.form', [
            'classification' => new EventClassification(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $classification = EventClassification::create($this->validated($request));

        return redirect()
            ->route('admin.event-classifications.index')
            ->with('status', "Klasifikasi {$classification->name} berhasil ditambahkan.");
    }

    public function edit(EventClassification $eventClassification): View
    {
        return view('admin.event-classifications.form', [
            'classification' => $eventClassification,
        ]);
    }

    public function update(Request $request, EventClassification $eventClassification): RedirectResponse
    {
        $eventClassification->update($this->validated($request, $eventClassification));

        return redirect()
            ->route('admin.event-classifications.index')
            ->with('status', "Klasifikasi {$eventClassification->name} berhasil diperbarui.");
    }

    public function destroy(EventClassification $eventClassification): RedirectResponse
    {
        if ($eventClassification->events()->exists()) {
            return back()->with(
                'error',
                "Klasifikasi {$eventClassification->name} masih dipakai oleh event dan tidak dapat dihapus."
            );
        }

        $name = $eventClassification->name;
        $eventClassification->delete();

        return back()->with('status', "Klasifikasi {$name} berhasil dihapus.");
    }

    /**
     * @return array{name: string, description: ?string}
     */
    private function validated(Request $request, ?EventClassification $current = null): array
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('event_classifications', 'name')->ignore($current?->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama klasifikasi wajib diisi.',
            'name.unique' => 'Nama klasifikasi sudah digunakan.',
            'name.max' => 'Nama klasifikasi maksimal 100 karakter.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
        ]);
    }
}