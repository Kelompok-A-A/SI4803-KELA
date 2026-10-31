<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\RegionAssignment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegionAssignmentController extends Controller
{
    public function index(): View
    {
        $regions = Region::query()
            ->with('assignment.chronicler')
            ->orderBy('name')
            ->get();

        $chroniclers = User::query()
            ->where('role_id', $this->chroniclerRoleId())
            ->withCount('regionAssignments')
            ->orderBy('name')
            ->get();

        return view('region-assignments.index', compact('regions', 'chroniclers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'region_id' => ['required', 'integer', Rule::exists('regions', 'id')],
            'chronicler_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role_id', $this->chroniclerRoleId()),
            ],
        ], [
            'region_id.required' => 'Pilih wilayah terlebih dahulu.',
            'region_id.exists' => 'Wilayah yang dipilih tidak ditemukan.',
            'chronicler_id.required' => 'Pilih pencatat terlebih dahulu.',
            'chronicler_id.exists' => 'Akun yang dipilih bukan Community Chronicler.',
        ]);

        $region = Region::findOrFail($validated['region_id']);

        try {
            RegionAssignment::create([
                'region_id' => $region->id,
                'chronicler_id' => $validated['chronicler_id'],
                'assigned_by' => $request->user()->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->with('error', "Wilayah {$region->name} sudah memiliki pencatat. Cabut penugasan lebih dulu.");
        }

        $chronicler = User::findOrFail($validated['chronicler_id']);

        return back()->with('status', "{$chronicler->name} ditugaskan ke {$region->name}.");
    }

    public function destroy(RegionAssignment $assignment): RedirectResponse
    {
        $assignment->load('region', 'chronicler');
        $message = "Penugasan {$assignment->chronicler?->name} di {$assignment->region?->name} dicabut.";

        $assignment->delete();

        return back()->with('status', $message);
    }

    private function chroniclerRoleId(): ?int
    {
        return Role::where('name', Role::CHRONICLER)->value('id');
    }
}