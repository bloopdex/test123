<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255|unique:categories,name,' . $this->route('category')->id,
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('app.val_cat_name_required'),
            'name.max'      => __('app.val_cat_name_max'),
            'name.unique'   => __('app.val_cat_name_unique'),
        ];
    }
}
