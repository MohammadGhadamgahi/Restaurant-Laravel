<?php

namespace App\Http\Requests;

use App\Enums\availabilityStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRestRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        //Request Validation For StoreRest
        return [
            'foodName' => ['required','string','max:255'],
            'price' => ['required','numeric','min:1'],
            'quantity' => ['sometimes',Rule::enum(availabilityStatus::class)],
            //
        ];
    }
}
