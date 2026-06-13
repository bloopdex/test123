<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'address' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => __('app.val_client_name'),
            'name.max'       => __('app.val_client_name_max'),
            'phone.required' => __('app.val_phone_required'),
            'phone.max'      => __('app.val_phone_max'),
        ];
    }
}
