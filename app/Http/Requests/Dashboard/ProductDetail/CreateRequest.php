<?php

namespace App\Http\Requests\Dashboard\ProductDetail;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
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
            "product_image" => "required",
            "product_category" => "required",
            "product_size" => "required",
            "product_material" => "required",
            "product_color" => "required",
            "product_tag" => "required",
            // "product_name" => "required",
            // "description" => "required",
            "product_type" => "required",
            "price" => "required",
            "barcode" => "required|min:7",
            "quantity" => "required",
        ];
    }
}
