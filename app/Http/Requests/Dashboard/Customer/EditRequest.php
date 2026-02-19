<?php

namespace App\Http\Requests\Dashboard\Customer;

use Illuminate\Foundation\Http\FormRequest;

class EditRequest extends FormRequest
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
      // $productId = $this->route('admin.products.update'); // Assuming the route parameter is named 'post'

      return [
         "product_name" => 'required|unique:products,name', // $productId
         "product_description" => "required|max:255",
      ];
   }
}
