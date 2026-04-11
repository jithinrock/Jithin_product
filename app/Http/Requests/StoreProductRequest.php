<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        return [
            'product_code' => 'required',
            'product_name' => 'required',
            'price' => 'required|numeric',
            'launch_date' => 'required|date',
            'fabric_colors' => 'required',
            'production_country' => 'required',
            'production_state' => 'required',
            'available_stock' => 'required|integer',
            'product_status' => 'required',
            'discount' => 'nullable|numeric',
            'tax' => 'required|numeric',
            'images' => $isUpdate ? 'nullable|array' : 'required|array',
            'inventories' => ($isUpdate ? 'nullable' : 'required') . '|array|max:5',
            'inventories.*.size' => 'required|in:S,M,L,XL,XXL',
            'inventories.*.length' => 'required|numeric|min:1',
            'inventories.*.quantity' => 'required|integer|min:1',
            'inventories.*.warehouse_location' => 'required|string',
            'inventories.*.last_restocked' => 'required'
        ];
    }
}
