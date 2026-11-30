<?php

namespace App\Http\Requests;

use App\Enums\availabilityStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //Request Validation For UpdateRest
            'foodName' => ['sometimes','required','string','max:255'],
            'price' => ['sometimes','required','numeric','min:1'],
            'quantity' => ['sometimes',Rule::enum(availabilityStatus::class)],
        ];
    }
}
