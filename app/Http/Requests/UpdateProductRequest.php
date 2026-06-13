<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0|gt:purchase_price',
            'stock_quantity' => 'required|integer|min:0',
            'minimum_stock'  => 'required|integer|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active'      => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'    => __('app.val_cat_required'),
            'category_id.exists'      => __('app.val_cat_exists'),
            'name.required'           => __('app.val_product_name'),
            'name.max'                => __('app.val_product_name_max'),
            'purchase_price.required' => __('app.val_buy_price_required'),
            'purchase_price.numeric'  => __('app.val_buy_price_numeric'),
            'purchase_price.min'      => __('app.val_buy_price_min'),
            'selling_price.required'  => __('app.val_sell_price_required'),
            'selling_price.numeric'   => __('app.val_sell_price_numeric'),
            'selling_price.min'       => __('app.val_sell_price_min'),
            'selling_price.gt'        => __('app.val_sell_price_gt'),
            'stock_quantity.required' => __('app.val_stock_required'),
            'stock_quantity.integer'  => __('app.val_stock_integer'),
            'stock_quantity.min'      => __('app.val_stock_min'),
            'minimum_stock.required'  => __('app.val_min_stock_required'),
            'minimum_stock.integer'   => __('app.val_min_stock_integer'),
            'minimum_stock.min'       => __('app.val_min_stock_min'),
            'image.image'             => __('app.val_image_image'),
            'image.mimes'             => __('app.val_image_mimes'),
            'image.max'               => __('app.val_image_max'),
        ];
    }
}
