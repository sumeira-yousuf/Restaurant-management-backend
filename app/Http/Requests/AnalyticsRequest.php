<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AnalyticsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'restaurant_id' => 'nullable|integer|exists:restaurants,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0|gte:min_amount',
            'start_hour' => 'nullable|integer|min:0|max:23',
            'end_hour' => 'nullable|integer|min:0|max:23|gte:start_hour'
        ];
    }

    public function messages(): array
    {
        return [
            'restaurant_id.integer' => 'The restaurant ID must be an integer.',
            'restaurant_id.exists' => 'The selected restaurant does not exist.',
            'start_date.date' => 'The start date must be a valid date.',
            'end_date.date' => 'The end date must be a valid date.',
            'end_date.after_or_equal' => 'The end date must be after or equal to the start date.',
            'min_amount.numeric' => 'The minimum amount must be a number.',
            'min_amount.min' => 'The minimum amount must be at least 0.',
            'max_amount.numeric' => 'The maximum amount must be a number.',
            'max_amount.min' => 'The maximum amount must be at least 0.',
            'max_amount.gte' => 'The maximum amount must be greater than or equal to the minimum amount.',
            'start_hour.integer' => 'The start hour must be an integer.',
            'start_hour.min' => 'The start hour must be between 0 and 23.',
            'start_hour.max' => 'The start hour must be between 0 and 23.',
            'end_hour.integer' => 'The end hour must be an integer.',
            'end_hour.min' => 'The end hour must be between 0 and 23.',
            'end_hour.max' => 'The end hour must be between 0 and 23.',
            'end_hour.gte' => 'The end hour must be greater than or equal to the start hour.'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
