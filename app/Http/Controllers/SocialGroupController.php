<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SocialGroup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SocialGroupController extends Controller
{
    /**
     * Memastikan hanya Admin dan Community Chronicler yang dapat mengakses.
     */
    private function authorizeAccess(): void
    {
        abort_unless(
            auth()->user()?->hasAnyRole([
                Role::ADMIN,
                Role::CHRONICLER,
            ]),
            403,
            'Anda tidak memiliki akses untuk mengelola kelompok sosial.'
        );
    }

    /**
     * Menampilkan daftar kelompok sosial.
     */
    public function index(Request $request)
    {
        $this->authorizeAccess();

        $query = SocialGroup::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('group_type', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $socialGroups = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('social-groups.index', compact('socialGroups'));
    }

    /**
     * Menampilkan form tambah kelompok sosial.
     */
    public function create()
    {
        $this->authorizeAccess();

        return view('social-groups.create');
    }

    /**
     * Menyimpan kelompok sosial baru.
     */
    public function store(Request $request)
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:social_groups,name'],
            'description' => ['nullable', 'string'],
            'group_type' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        SocialGroup::create($validated);

        return redirect()
            ->route('social-groups.index')
            ->with('success', 'Kelompok sosial berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kelompok sosial.
     */
    public function show(SocialGroup $socialGroup)
    {
        $this->authorizeAccess();

        $socialGroup->load('events');

        return view('social-groups.show', compact('socialGroup'));
    }

    /**
     * Menampilkan form edit kelompok sosial.
     */
    public function edit(SocialGroup $socialGroup)
    {
        $this->authorizeAccess();

        return view('social-groups.edit', compact('socialGroup'));
    }

    /**
     * Memperbarui data kelompok sosial.
     */
    public function update(Request $request, SocialGroup $socialGroup)
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('social_groups', 'name')->ignore($socialGroup->id),
            ],
            'description' => ['nullable', 'string'],
            'group_type' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $socialGroup->update($validated);

        return redirect()
            ->route('social-groups.index')
            ->with('success', 'Data kelompok sosial berhasil diperbarui.');
    }

    /**
     * Menghapus kelompok sosial.
     */
    public function destroy(SocialGroup $socialGroup)
    {
        $this->authorizeAccess();

        $socialGroup->delete();

        return redirect()
            ->route('social-groups.index')
            ->with('success', 'Kelompok sosial berhasil dihapus.');
    }
}
