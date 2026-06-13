@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.dashboard_title') }}</h2>
        <p class="text-muted mb-0">{{ __('app.dashboard_subtitle') }}</p>
    </div>
</div>

{{-- Rangée 1 : Stats globales --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(15,52,96,0.1);">
                    <i class="bi bi-box fs-5" style="color:#0f3460;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small fw-semibold text-truncate">{{ __('app.stat_products') }}</div>
                    <div class="fw-bold" style="font-size:1.5rem;line-height:1.1;color:#1a1a2e;">{{ $stats['total_products'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(226,185,106,0.15);">
                    <i class="bi bi-tags fs-5" style="color:#e2b96a;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small fw-semibold text-truncate">{{ __('app.stat_categories') }}</div>
                    <div class="fw-bold" style="font-size:1.5rem;line-height:1.1;color:#1a1a2e;">{{ $stats['total_categories'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(25,135,84,0.1);">
                    <i class="bi bi-people fs-5" style="color:#198754;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small fw-semibold text-truncate">{{ __('app.stat_clients') }}</div>
                    <div class="fw-bold" style="font-size:1.5rem;line-height:1.1;color:#1a1a2e;">{{ $stats['total_clients'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(13,202,240,0.1);">
                    <i class="bi bi-layers fs-5" style="color:#0dcaf0;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small fw-semibold text-truncate">{{ __('app.stat_stock') }}</div>
                    <div class="fw-bold" style="font-size:1.5rem;line-height:1.1;color:#1a1a2e;"><span dir="ltr">{{ number_format($stats['total_stock']) }}</span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(226,185,106,0.15);">
                    <i class="bi bi-receipt fs-5" style="color:#e2b96a;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small fw-semibold text-truncate">{{ __('app.stat_sales') }}</div>
                    <div class="fw-bold" style="font-size:1.5rem;line-height:1.1;color:#1a1a2e;">{{ $stats['total_sales'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(25,135,84,0.1);">
                    <i class="bi bi-graph-up-arrow fs-5" style="color:#198754;"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small fw-semibold text-truncate">{{ __('app.stat_revenue') }}</div>
                    <div class="fw-bold" style="font-size:1.1rem;line-height:1.1;color:#1a1a2e;">
                        <span dir="ltr">{{ number_format($stats['total_revenue'], 2, ',', ' ') }} {{ __('app.currency') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Rangée 2 : Ventes par période + Valeur inventaire --}}
<div class="row g-3 mb-4">
    {{-- Cette semaine --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-primary">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">{{ __('app.stat_week') }}</span>
                    <span class="badge bg-primary rounded-pill">{{ $stats['sales_week'] }} {{ __('app.stat_week_invoices') }}</span>
                </div>
                <div class="fw-bold mb-1" style="font-size:1.5rem;color:#1a1a2e;">
                    <span dir="ltr">{{ number_format($stats['revenue_week'], 2, ',', ' ') }}</span>
                </div>
                <small class="text-muted">{{ __('app.currency') }}</small>
                <div class="mt-2 small text-muted">
                    <i class="bi bi-calendar-week me-1"></i>{{ __('app.stat_week_range') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Ce mois --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-success">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">{{ __('app.stat_month') }}</span>
                    <span class="badge bg-success rounded-pill">{{ $stats['sales_month'] }} {{ __('app.stat_month_invoices') }}</span>
                </div>
                <div class="fw-bold mb-1" style="font-size:1.5rem;color:#1a1a2e;">
                    <span dir="ltr">{{ number_format($stats['revenue_month'], 2, ',', ' ') }}</span>
                </div>
                <small class="text-muted">{{ __('app.currency') }}</small>
                <div class="mt-2 small text-muted">
                    <i class="bi bi-calendar-month me-1"></i>{{ now()->translatedFormat('F Y') }}
                </div>
            </div>
        </div>
    </div>

    {{-- 6 derniers mois --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-info">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">{{ __('app.stat_6months') }}</span>
                    <span class="badge bg-info rounded-pill">{{ $stats['sales_6months'] }} {{ __('app.stat_6months_invoices') }}</span>
                </div>
                <div class="fw-bold mb-1" style="font-size:1.5rem;color:#1a1a2e;">
                    <span dir="ltr">{{ number_format($stats['revenue_6months'], 2, ',', ' ') }}</span>
                </div>
                <small class="text-muted">{{ __('app.currency') }}</small>
                <div class="mt-2 small text-muted">
                    <i class="bi bi-calendar-range me-1"></i>{{ now()->subMonths(6)->translatedFormat('F Y') }} — {{ now()->translatedFormat('F Y') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Valeur inventaire --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-danger">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">{{ __('app.stat_value') }}</span>
                    <i class="bi bi-cash-stack fs-5" style="color:#dc3545;"></i>
                </div>
                <div class="fw-bold mb-1" style="font-size:1.5rem;color:#1a1a2e;">
                    <span dir="ltr">{{ number_format($stats['total_value'], 2, ',', ' ') }}</span>
                </div>
                <small class="text-muted">{{ __('app.currency') }}</small>
                <div class="mt-2 small text-muted">
                    <i class="bi bi-info-circle me-1"></i>{{ __('app.stat_value_note_short') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Rangée 3 : Top Clients + Produits en risque --}}
<div class="row g-3 mb-4">
    {{-- Top 5 clients --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h6 class="fw-bold mb-0" style="color:#1a1a2e;">
                    <i class="bi bi-trophy me-2" style="color:#e2b96a;"></i>{{ __('app.top_clients_title') }}
                </h6>
                <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary btn-sm">
                    {{ __('app.view_all') }}
                </a>
            </div>
            <div class="card-body p-0">
                @if($topClients->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-2 d-block mb-2"></i>
                        {{ __('app.no_sales_yet') }}
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($topClients as $index => $client)
                        <a href="{{ route('clients.show', $client) }}"
                           class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 px-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                 style="width:40px;height:40px;font-size:0.9rem;
                                        background:{{ $index === 0 ? '#e2b96a' : ($index === 1 ? '#adb5bd' : ($index === 2 ? '#cd7f32' : '#6c757d')) }};">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-truncate">{{ $client->name }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-receipt me-1"></i>{{ $client->invoices_count ?? $client->invoices()->count() }} {{ __('app.invoices_count') }}
                                </small>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <span class="fw-bold" style="color:#0f3460;">
                                    <span dir="ltr">{{ number_format($client->invoices_sum_total_amount ?? 0, 2, ',', ' ') }}</span>
                                </span>
                                <small class="text-muted d-block">{{ __('app.currency') }}</small>
                            </div>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Produits en risque --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h6 class="fw-bold mb-0" style="color:#1a1a2e;">
                    <i class="bi bi-exclamation-triangle me-2" style="color:#dc3545;"></i>{{ __('app.low_stock_title') }}
                </h6>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                    {{ __('app.view_all') }}
                </a>
            </div>
            <div class="card-body p-0">
                @if($lowStockProducts->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle fs-2 d-block mb-2" style="color:#198754;"></i>
                        {{ __('app.all_stock_ok') }}
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($lowStockProducts as $product)
                        <a href="{{ route('products.show', $product) }}"
                           class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 px-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0
                                        {{ $product->stock_quantity == 0 ? 'bg-danger' : 'bg-warning' }}"
                                 style="width:44px;height:44px;">
                                <i class="bi {{ $product->stock_quantity == 0 ? 'bi-exclamation-octagon' : 'bi-exclamation-triangle' }} text-white fs-5"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-truncate">{{ $product->name }}</div>
                                <small class="text-muted">
                                    {{ __('app.current_stock_label') }} :
                                    <span class="{{ $product->stock_quantity == 0 ? 'text-danger fw-bold' : 'text-warning fw-bold' }}">
                                        {{ $product->stock_quantity }}
                                    </span>
                                    / {{ $product->minimum_stock }}
                                </small>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <span class="badge {{ $product->stock_quantity == 0 ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill">
                                    {{ $product->stock_quantity == 0 ? __('app.out_of_stock') : __('app.low_stock_badge') }}
                                </span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Rangée 4 : Accès rapides --}}
<div class="row g-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#1a1a2e;">{{ __('app.quick_access') }}</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-cart-plus me-1"></i>{{ __('app.btn_new_sale') }}
                    </a>
                    <a href="{{ route('products.create') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>{{ __('app.btn_new_product') }}
                    </a>
                    <a href="{{ route('categories.create') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>{{ __('app.btn_new_category') }}
                    </a>
                    <a href="{{ route('clients.create') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-person-plus me-1"></i>{{ __('app.btn_new_client') }}
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-cart-plus me-1"></i>{{ __('app.btn_buy_products') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
