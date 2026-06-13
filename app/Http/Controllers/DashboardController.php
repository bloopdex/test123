<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products'   => Product::count(),
            'total_categories' => Category::count(),
            'total_clients'    => Client::count(),
            'total_stock'      => Product::sum('stock_quantity'),
            'total_value'      => Product::selectRaw('SUM(stock_quantity * purchase_price) as total')->value('total') ?? 0,
            'total_sales'      => Invoice::count(),
            'total_revenue'    => Invoice::sum('total_amount') ?? 0,

            // Ventes par période
            'revenue_week'    => Invoice::whereBetween('sale_date', [
                                    Carbon::now()->startOfWeek(),
                                    Carbon::now()->endOfWeek(),
                                  ])->sum('total_amount') ?? 0,
            'revenue_month'   => Invoice::whereMonth('sale_date', Carbon::now()->month)
                                  ->whereYear('sale_date', Carbon::now()->year)
                                  ->sum('total_amount') ?? 0,
            'revenue_6months' => Invoice::where('sale_date', '>=', Carbon::now()->subMonths(6))
                                  ->sum('total_amount') ?? 0,
            'sales_week'      => Invoice::whereBetween('sale_date', [
                                    Carbon::now()->startOfWeek(),
                                    Carbon::now()->endOfWeek(),
                                  ])->count(),
            'sales_month'     => Invoice::whereMonth('sale_date', Carbon::now()->month)
                                  ->whereYear('sale_date', Carbon::now()->year)
                                  ->count(),
            'sales_6months'   => Invoice::where('sale_date', '>=', Carbon::now()->subMonths(6))
                                  ->count(),
        ];

        // Top 5 clients
        $topClients = Client::withSum('invoices', 'total_amount')
            ->withCount('invoices')
            ->orderByDesc('invoices_sum_total_amount')
            ->having('invoices_sum_total_amount', '>', 0)
            ->limit(5)
            ->get();

        // Produits en risque (stock <= minimum_stock)
        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->orderBy('stock_quantity')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact('stats', 'topClients', 'lowStockProducts'));
    }
}
