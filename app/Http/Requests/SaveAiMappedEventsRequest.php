<?php

namespace App\Http\Requests;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

/** PBI 11: analyst menyimpan event hasil tinjauan draf AI. */
class SaveAiMappedEventsRequest extends FormRequest
{
    public const MAX_EVENTS = 5;

    /** Hanya analyst pemilik draf yang boleh menyimpan. */
    public function authorize(): bool
    {
        $user = $this->user();
        $draft = $this->route('aiMappingDraft');

        return $user !== null
            && $user->isAnalyst()
            && $draft !== null
            && (int) $draft->user_id === (int) $user->id;
    }

    /** Hanya event yang dicentang ("selected") yang divalidasi dan disimpan. */
    protected function prepareForValidation(): void
    {
        $selected = collect($this->input('events', []))
            ->filter(fn ($event) => is_array($event) && ! empty($event['selected']))
            ->all();

        $this->merge(['events' => $selected]);
    }

    public function rules(): array
    {
        $bounds = Event::BANDUNG_BOUNDS;

        return [
            'events' => ['required', 'array', 'min:1', 'max:'.self::MAX_EVENTS],
            'events.*.title' => ['required', 'string', 'max:255'],
            'events.*.description' => ['required', 'string', 'max:5000'],
            'events.*.occurred_at' => [
                'bail',
                'required',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (Carbon::parse($value, 'Asia/Jakarta')->isFuture()) {
                        $fail('Waktu kejadian tidak boleh di masa depan.');
                    }
                },
            ],
            'events.*.latitude' => ['required', 'numeric', "between:{$bounds['lat_min']},{$bounds['lat_max']}"],
            'events.*.longitude' => ['required', 'numeric', "between:{$bounds['lng_min']},{$bounds['lng_max']}"],
            'events.*.region_id' => ['required', 'integer', 'exists:regions,id'],
            'events.*.event_classification_id' => ['required', 'integer', 'exists:event_classifications,id'],
            'events.*.social_group_ids' => ['nullable', 'array'],
            'events.*.social_group_ids.*' => ['integer', 'exists:social_groups,id'],
        ];
    }

    public function messages(): array
    {
        $messages = [
            'events.required' => 'Pilih minimal satu event untuk disimpan.',
            'events.min' => 'Pilih minimal satu event untuk disimpan.',
            'events.max' => 'Maksimal '.self::MAX_EVENTS.' event per analisis.',
            'events.*.occurred_at.date' => 'Waktu kejadian event ke-:position tidak valid.',
            'events.*.latitude.between' => 'Lokasi event ke-:position harus berada di dalam wilayah Kota Bandung.',
            'events.*.longitude.between' => 'Lokasi event ke-:position harus berada di dalam wilayah Kota Bandung.',
            'events.*.region_id.exists' => 'Wilayah event ke-:position tidak valid.',
            'events.*.event_classification_id.exists' => 'Klasifikasi event ke-:position tidak valid.',
            'events.*.social_group_ids.*.exists' => 'Kelompok sosial event ke-:position tidak valid.',
        ];

        $labels = [
            'title' => 'Judul',
            'description' => 'Kronologi',
            'occurred_at' => 'Waktu kejadian',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'region_id' => 'Wilayah',
            'event_classification_id' => 'Klasifikasi',
        ];

        foreach ($labels as $field => $label) {
            $messages["events.*.{$field}.required"] = "{$label} event ke-:position wajib diisi.";
        }

        return $messages;
    }
}