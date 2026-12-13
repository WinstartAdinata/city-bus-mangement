<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        $messages = [
            'phone.regex' => __('messages.validation.phone_format'),
            'passengers.*.phone.regex' => __('messages.validation.phone_format'),
            'different' => __('messages.validation.different_2'),
            'enum' => __('messages.validation.in'),
            'before' => __('messages.validation.before_today'),
        ];

        foreach (['required', 'string', 'email', 'min', 'max', 'numeric', 'integer', 'unique', 'confirmed', 'alpha_dash', 'exists', 'boolean', 'in', 'array', 'distinct', 'date', 'after', 'after_or_equal'] as $rule) {
            $messages[$rule] = __("messages.validation.{$rule}");
        }

        return [...$messages, ...$this->sizeMessages()];
    }

    /**
     * "min"/"max" bawaan berbicara soal jumlah karakter,
     * jadi field angka dan array butuh pesan sendiri.
     */
    private function sizeMessages(): array
    {
        $messages = [];

        foreach ($this->rules() as $field => $rules) {
            $rules = array_filter((array) $rules, 'is_string');

            if (array_intersect($rules, ['integer', 'numeric'])) {
                $messages["{$field}.min"] = __('messages.validation.min_value');
                $messages["{$field}.max"] = __('messages.validation.max_value');
            } elseif (in_array('array', $rules, true)) {
                $messages["{$field}.min"] = __("messages.validation.{$field}_required");
            }
        }

        return $messages;
    }
}
