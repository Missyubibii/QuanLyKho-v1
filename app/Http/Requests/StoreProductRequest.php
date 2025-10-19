<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Hàm này sẽ kiểm tra quyền của người dùng.
        // Chúng ta sẽ dùng ProductPolicy để làm việc này trong controller,
        // nên ở đây có thể để 'true' một cách an toàn.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        // Đây là nơi chứa tất cả các rule validation cho việc tạo mới sản phẩm
        return [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'quantity' => 'required|integer|min:0',
            'price_buy' => 'required|numeric|min:0',
            'price_sell' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'unit' => 'nullable|string|max:50',
            'min_stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'barcode' => 'nullable|string|unique:products,barcode',
            'status' => 'required|in:active,inactive',
        ];
    }
}
