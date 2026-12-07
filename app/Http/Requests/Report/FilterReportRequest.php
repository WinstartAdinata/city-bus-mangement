<?php

namespace App\Http\Requests\Report;

use App\Http\Requests\BaseRequest;

class FilterReportRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'bus_id' => ['nullable', 'exists:buses,id'],
            'departure_from' => ['nullable', 'date'],
            'departure_to' => ['nullable', 'date', 'after_or_equal:departure_from'],
            'arrival_from' => ['nullable', 'date'],
            'arrival_to' => ['nullable', 'date', 'after_or_equal:arrival_from'],
        ];
    }

    public function attributes(): array
    {
        return [
            'bus_id' => __('messages.transaction_report.bus'),
            'departure_from' => __('messages.transaction_report.departure_from'),
            'departure_to' => __('messages.transaction_report.departure_to'),
            'arrival_from' => __('messages.transaction_report.arrival_from'),
            'arrival_to' => __('messages.transaction_report.arrival_to'),
        ];
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'date' => __('messages.validation.date'),
            'after_or_equal' => __('messages.validation.after_or_equal'),
            'exists' => __('messages.validation.exists'),
        ]);
    }

    /** Hanya filter yang terisi, dikirim ke service. */
    public function filters(): array
    {
        return array_filter($this->validated(), fn($value) => filled($value));
    }
}
