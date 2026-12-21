<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** PBI 11: input analyst untuk analisis teks berita/catatan oleh AI. */
class AnalyzeAiMappingRequest extends FormRequest
{
    public const MIN_TEXT = 30;

    public const MAX_TEXT = 6000;

    public function authorize(): bool
    {
        return $this->user()?->isAnalyst() ?? false;
    }

    public function rules(): array
    {
        return [
            'source_text' => ['required', 'string', 'min:'.self::MIN_TEXT, 'max:'.self::MAX_TEXT],
            'source_type' => ['required', Rule::in(array_keys(Event::SOURCE_LABELS))],
            // Sama dengan aturan PBI 9: wajib untuk berita/media sosial saja.
            'source_name' => [Rule::requiredIf(fn () => $this->requiresSource()), 'nullable', 'string', 'max:255'],
            'source_url' => [Rule::requiredIf(fn () => $this->requiresSource()), 'nullable', 'url:http,https', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'source_text' => 'teks sumber',
            'source_type' => 'jenis sumber',
            'source_name' => 'nama sumber',
            'source_url' => 'tautan sumber',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'source_text.min' => 'Teks sumber terlalu pendek (minimal '.self::MIN_TEXT.' karakter).',
            'source_text.max' => 'Teks sumber terlalu panjang (maksimal '.self::MAX_TEXT.' karakter).',
            'url' => ':Attribute harus berupa tautan http/https yang valid.',
            'source_name.required' => 'Nama sumber wajib diisi untuk sumber berita atau media sosial.',
            'source_url.required' => 'Tautan sumber wajib diisi untuk sumber berita atau media sosial.',
        ];
    }

    /** True bila jenis sumber berita/media sosial (nama sumber & URL wajib). */
    public function requiresSource(): bool
    {
        return in_array($this->input('source_type'), [Event::SOURCE_NEWS, Event::SOURCE_SOCIAL], true);
    }
}