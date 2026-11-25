<?php

namespace App\Http\Requests;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public const MAX_ATTACHMENTS = 10;

    public function authorize(): bool
    {
        return $this->user()?->isChronicler() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            // Kronologi kejadian (disimpan di kolom events.description).
            'description' => ['required', 'string', 'max:5000'],

            'occurred_at' => [
                'bail',
                'required',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($this->parseOccurredAt($value)->isFuture()) {
                        $fail('Waktu kejadian tidak boleh di masa depan.');
                    }
                },
            ],

            // Hanya titik di dalam batas Kota Bandung (sama dengan peta analyst).
            'latitude' => ['required', 'numeric',
                'between:' . Event::BANDUNG_BOUNDS['lat_min'] . ',' . Event::BANDUNG_BOUNDS['lat_max']],
            'longitude' => ['required', 'numeric',
                'between:' . Event::BANDUNG_BOUNDS['lng_min'] . ',' . Event::BANDUNG_BOUNDS['lng_max']],

            // Wilayah hanya boleh yang ditugaskan ke chronicler ini.
            'region_id' => [
                'required',
                'integer',
                Rule::exists('region_assignments', 'region_id')
                    ->where('chronicler_id', $this->user()?->id),
            ],

            'event_classification_id' => ['required', 'integer', 'exists:event_classifications,id'],

            // Nama sumber & URL wajib hanya untuk berita/media sosial;
            // jenis "pengamatan langsung" boleh tanpa keduanya.
            'source_name' => [Rule::requiredIf(fn () => $this->requiresSource()), 'nullable', 'string', 'max:255'],
            'source_type' => ['required', Rule::in(array_keys(Event::SOURCE_LABELS))],
            'source_url' => [Rule::requiredIf(fn () => $this->requiresSource()), 'nullable', 'url:http,https', 'max:2048'],

            'social_group_ids' => ['nullable', 'array'],
            'social_group_ids.*' => ['integer', 'exists:social_groups,id'],

            'attachments' => ['nullable', 'array', 'max:' . self::MAX_ATTACHMENTS],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'description' => 'kronologi',
            'occurred_at' => 'waktu kejadian',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
            'region_id' => 'wilayah',
            'event_classification_id' => 'klasifikasi',
            'source_name' => 'nama sumber',
            'source_type' => 'jenis sumber',
            'source_url' => 'tautan sumber',
            'social_group_ids' => 'kelompok sosial',
            'attachments' => 'foto bukti',
            'attachments.*' => 'foto bukti',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'url' => ':Attribute harus berupa tautan http/https yang valid.',
            'attachments.max' => 'Maksimal ' . self::MAX_ATTACHMENTS . ' foto bukti.',
            'attachments.*.max' => 'Ukuran tiap foto maksimal 5 MB.',
            'attachments.*.mimes' => 'Foto bukti harus berformat JPG atau PNG.',
            'source_name.required' => 'Nama sumber wajib diisi untuk sumber berita atau media sosial.',
            'source_url.required' => 'Tautan sumber wajib diisi untuk sumber berita atau media sosial.',
            'latitude.between' => 'Lokasi harus berada di dalam wilayah Kota Bandung.',
            'longitude.between' => 'Lokasi harus berada di dalam wilayah Kota Bandung.',
            'region_id.exists' => 'Wilayah tersebut bukan wilayah penugasan Anda.',
        ];
    }

    /** True bila jenis sumber berita/media sosial (nama sumber & URL wajib). */
    public function requiresSource(): bool
    {
        return in_array($this->input('source_type'), [Event::SOURCE_NEWS, Event::SOURCE_SOCIAL], true);
    }

    /**
     * Nilai kolom sumber untuk disimpan. Pengamatan langsung disimpan sebagai
     * string kosong (kolom source_name/source_url di database bisa NOT NULL).
     */
    public function sourceAttributes(): array
    {
        $direct = ! $this->requiresSource();

        return [
            'source_name' => $direct ? '' : $this->validated('source_name'),
            'source_type' => $this->validated('source_type'),
            'source_url' => $direct ? '' : $this->validated('source_url'),
        ];
    }

    /** Input form dalam WIB, disimpan dalam UTC. */
    public function occurredAtUtc(): Carbon
    {
        return $this->parseOccurredAt($this->input('occurred_at'))->utc();
    }

    private function parseOccurredAt(mixed $value): Carbon
    {
        return Carbon::parse($value, 'Asia/Jakarta');
    }
}
