<?php

namespace App\Http\Requests\Site\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            "phone" => 'required|min:7|max:13',
            "email" => "required",
            "firstname" => "required",
            "lastname" => "required",
            "addressFirst" => "required",
            "apt" => "required|min:1|max:10",
            "city" => "required",
            "country" => "required",
            "state" => "required",
            "postalCode" => "required|min:4|max:6",
        ];
    }
}
