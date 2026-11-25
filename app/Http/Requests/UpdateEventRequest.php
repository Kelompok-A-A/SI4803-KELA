<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;

class UpdateEventRequest extends StoreEventRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            // ID lampiran lama yang dicentang untuk dihapus.
            'remove_attachments' => ['nullable', 'array'],
            'remove_attachments.*' => ['integer'],
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $event = $this->route('event');

            $remaining = $event->attachments()
                ->whereNotIn('id', $this->input('remove_attachments', []))
                ->count();

            $new = count($this->file('attachments', []));

            if ($remaining + $new > self::MAX_ATTACHMENTS) {
                $validator->errors()->add(
                    'attachments',
                    'Total foto bukti maksimal ' . self::MAX_ATTACHMENTS
                    . " (saat ini {$remaining} foto tersisa, Anda menambah {$new})."
                );
            }
        });
    }
}
