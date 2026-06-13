<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => __('app.val_qty_required'),
            'quantity.integer'  => __('app.val_qty_integer'),
            'quantity.min'      => __('app.val_qty_min'),
        ];
    }
}
