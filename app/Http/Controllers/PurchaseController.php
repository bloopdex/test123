<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;

class PurchaseController extends Controller
{
    public function store(StorePurchaseRequest $request, Product $product)
    {
        Purchase::create([
            'product_id'    => $product->id,
            'quantity'      => $request->quantity,
            'purchase_date' => now()->toDateString(),
        ]);

        $product->increment('stock_quantity', $request->quantity);

        return redirect()->route('products.index')->with('success', __('app.purchase_done'));
    }
}
