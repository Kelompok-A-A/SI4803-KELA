<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    /** Chronicler mengisi waktu dalam WIB; database menyimpan UTC. */
    public const INPUT_TIMEZONE = 'Asia/Jakarta';
    public const INPUT_FORMAT = 'Y-m-d\TH:i';

    public function authorize(): bool
    {
        return $this->user()?->isChronicler() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'occurred_at' => [
                'bail',
                'required',
                'date_format:' . self::INPUT_FORMAT,
                function (string $attribute, mixed $value, \Closure $fail) {
                    $time = Carbon::createFromFormat(
                        self::INPUT_FORMAT,
                        $value,
                        self::INPUT_TIMEZONE
                    );

                    if ($time->isFuture()) {
                        $fail('Waktu kejadian tidak boleh di masa depan.');
                    }
                },
            ],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],

            // Wilayah harus benar-benar ditugaskan ke chronicler yang login.
            'region_id' => [
                'required',
                'integer',
                Rule::exists('region_assignments', 'region_id')
                    ->where('chronicler_id', $this->user()->id),
            ],

            'event_classification_id' => [
                'required',
                'integer',
                'exists:event_classifications,id',
            ],

            // Kelompok sosial yang terlibat dalam event.
            'social_group_ids' => ['nullable', 'array'],
            'social_group_ids.*' => [
                'integer',
                'distinct',
                'exists:social_groups,id',
            ],

            // Foto bukti event: JPG, JPEG, atau PNG, maksimal 5 MB per foto.
            'attachments' => ['nullable', 'array'],
            'attachments.*' => [
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul event wajib diisi.',
            'title.max' => 'Judul event maksimal 255 karakter.',
            'description.max' => 'Deskripsi maksimal 2000 karakter.',
            'occurred_at.required' => 'Waktu kejadian wajib diisi.',
            'occurred_at.date_format' => 'Format waktu kejadian tidak valid.',
            'latitude.required' => 'Latitude wajib diisi.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus di antara -90 dan 90.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus di antara -180 dan 180.',
            'region_id.required' => 'Wilayah wajib dipilih.',
            'region_id.exists' => 'Wilayah tidak termasuk penugasan Anda.',
            'event_classification_id.required' => 'Klasifikasi event wajib dipilih.',
            'event_classification_id.exists' => 'Klasifikasi event tidak valid.',
            'social_group_ids.array' => 'Format pilihan kelompok sosial tidak valid.',
            'social_group_ids.*.exists' => 'Kelompok sosial yang dipilih tidak valid.',
            'social_group_ids.*.distinct' => 'Kelompok sosial tidak boleh dipilih berulang.',
            'attachments.*.image' => 'File bukti harus berupa gambar.',
            'attachments.*.mimes' => 'Foto bukti harus berformat JPG, JPEG, atau PNG.',
            'attachments.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ];
    }

    /** Waktu kejadian dari input WIB, diubah ke UTC untuk disimpan. */
    public function occurredAtUtc(): Carbon
    {
        return Carbon::createFromFormat(
            self::INPUT_FORMAT,
            $this->validated('occurred_at'),
            self::INPUT_TIMEZONE
        )->utc();
    }
}