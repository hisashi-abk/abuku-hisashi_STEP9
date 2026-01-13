<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSaleRequest extends FormRequest
{
    protected $product;

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $productId = $this->route('productId');
        $this->product = Product::findOrFail($productId);
    }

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
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $this->product->stock],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'quantity.required' => '個数を入力してください',
            'quantity.integer' => '個数は整数で入力してください',
            'quantity.min' => '個数は1以上で入力してください',
            'quantity.max' => '在庫数を超えています。在庫: ' . $this->product->stock,
        ];
    }
}
