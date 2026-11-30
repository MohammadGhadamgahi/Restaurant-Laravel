<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKarbarRequest extends FormRequest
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
        return [
            //For UpdateKarbar
            'name' =>['sometimes','required','string','max:255'],
            'phone' =>['sometimes','required','max:20','regex:/^([0-9+\s\-\(\)]*)+$/'],
            'address' =>['sometimes','required','string','max:300'],
        ];
    }
}
