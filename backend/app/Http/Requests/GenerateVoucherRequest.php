<?php

namespace App\Http\Requests;

use App\Enums\AircraftType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateVoucherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'id' => 'required|string|max:255',
            'flightNumber' => 'required|string|max:255',
            'date' => 'required|string|max:255',
            'aircraft' => ['required', Rule::enum(AircraftType::class)],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'crew name',
            'id' => 'crew id',
            'flightNumber' => 'flight number',
            'date' => 'flight date',
            'aircraft' => 'aircraft type'
        ];
    }
}
