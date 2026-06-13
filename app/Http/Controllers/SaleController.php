<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('client')->latest()->paginate(10);
        return view('sales.index', compact('invoices'));
    }

    public function create()
    {
        $clients  = Client::orderBy('name')->get();
        $products = Product::where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();
        $cart = session('cart', []);

        return view('sales.create', compact('clients', 'products', 'cart'));
    }

    public function addTemp(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ], [
            'product_id.required' => __('app.val_sale_product_required'),
            'product_id.exists'   => __('app.val_sale_product_exists'),
            'quantity.required'   => __('app.val_qty_required'),
            'quantity.integer'    => __('app.val_qty_integer'),
            'quantity.min'        => __('app.val_qty_min'),
        ]);

        $product    = Product::findOrFail($request->product_id);
        $stockDispo = $product->stock_quantity;

        if ($request->quantity > $stockDispo) {
            return redirect()->back()->with('error', __('app.err_stock_insufficient', [
                'product' => $product->name,
                'stock'   => $stockDispo,
            ]));
        }

        $cart = session('cart', []);
        $cart[$request->product_id] = [
            'product_id'  => $product->id,
            'name'        => $product->name,
            'quantity'    => (int) $request->quantity,
            'unit_price'  => (float) $product->selling_price,
            'total_price' => (float) $product->selling_price * (int) $request->quantity,
        ];

        session(['cart' => $cart]);

        return redirect()->back()->with('success', __('app.cart_item_added'));
    }

    public function removeTemp(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);

        return redirect()->back()->with('success', __('app.cart_item_removed'));
    }

    public function store(StoreSaleRequest $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', __('app.err_cart_empty'));
        }

        // Re-check stock for every item
        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if (! $product) {
                return redirect()->back()->with('error', __('app.err_product_not_found'));
            }
            if ($item['quantity'] > $product->stock_quantity) {
                return redirect()->back()->with('error', __('app.err_stock_insufficient', [
                    'product' => $product->name,
                    'stock'   => $product->stock_quantity,
                ]));
            }
        }

        $totalAmount = array_sum(array_column($cart, 'total_price'));

        $invoice = null;

        DB::transaction(function () use ($request, $cart, $totalAmount, &$invoice) {
            $invoice = Invoice::create([
                'invoice_number' => '',
                'client_id'      => $request->client_id,
                'total_amount'   => $totalAmount,
                'sale_date'      => now(),
                'notes'          => $request->notes,
            ]);

            $invoice->update([
                'invoice_number' => Invoice::generateInvoiceNumber($invoice->id),
            ]);

            foreach ($cart as $item) {
                InvoiceItem::create([
                    'invoice_id'  => $invoice->id,
                    'product_id'  => $item['product_id'],
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'total_price' => $item['total_price'],
                ]);

                Product::where('id', $item['product_id'])
                    ->decrement('stock_quantity', $item['quantity']);
            }
        });

        session()->forget('cart');

        return redirect()->route('sales.show', $invoice)->with('success', __('app.sale_created'));
    }

    public function show(Invoice $sale)
    {
        $invoice = $sale->load('client', 'items.product');
        return view('sales.show', compact('invoice'));
    }

    public function destroy(Invoice $sale)
    {
        $invoice = $sale->load('items');

        foreach ($invoice->items as $item) {
            Product::where('id', $item->product_id)
                ->increment('stock_quantity', $item->quantity);
        }

        $invoice->delete();

        return redirect()->route('sales.index')->with('success', __('app.sale_deleted'));
    }
}
