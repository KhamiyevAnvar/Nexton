<?php

namespace App\Http\Requests\Dashboard\ProductDetail;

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
         // "product_name" => 'required|unique:products,name', // $productId
         "quantity" => "required",
         "status" => "required",
         "barcode" => "required",
         "price" => "required",
         "product_category" => "required|exists:categories,id",
         "product_color" => "required",
         "product_size" => "required",
         "product_tag" => "required",
         "product_material" => "required",
         // "publishing_at" => "required",
      ];
   }
}
