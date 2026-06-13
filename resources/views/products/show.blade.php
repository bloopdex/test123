@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ $product->name }}</h2>
        <p class="text-muted mb-0">{{ $product->category->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('products.buy', $product) }}" class="btn btn-success">
            <i class="bi bi-cart-plus me-1"></i> {{ __('app.btn_buy') }}
        </a>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> {{ __('app.btn_edit') }}
        </a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i> {{ __('app.back') }}
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                         class="rounded-3 mb-3" style="width:100%;max-height:250px;object-fit:cover;">
                @else
                    <div class="rounded-3 bg-light d-flex align-items-center justify-content-center mb-3"
                         style="height:180px;">
                        <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                    </div>
                @endif
                @if($product->isCriticalStock())
                    <span class="badge bg-danger fs-6 px-3 py-2">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ __('app.badge_critical_stock') }}
                    </span>
                @else
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>{{ __('app.badge_normal_stock') }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.5px;">{{ __('app.product_info') }}</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">{{ __('app.col_category') }}</div>
                        <div class="fw-semibold">{{ $product->category->name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">{{ __('app.col_status') }}</div>
                        <div>
                            @if($product->is_active)
                                <span class="badge bg-success">{{ __('app.status_active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('app.status_inactive') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">{{ __('app.col_buy_price') }}</div>
                        <div class="fw-bold fs-5"><span dir="ltr">{{ number_format($product->purchase_price, 2, ',', ' ') }} {{ __('app.currency') }}</span></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">{{ __('app.col_sell_price_list') }}</div>
                        <div class="fw-bold fs-5 text-success"><span dir="ltr">{{ number_format($product->selling_price, 2, ',', ' ') }} {{ __('app.currency') }}</span></div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small">{{ __('app.current_stock_label') }}</div>
                        <div class="fw-bold fs-4 {{ $product->isCriticalStock() ? 'text-danger' : 'text-success' }}">
                            {{ $product->stock_quantity }}
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small">{{ __('app.risk_qty_label') }}</div>
                        <div class="fw-bold fs-4 text-warning">{{ $product->minimum_stock }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small">{{ __('app.stock_value_label') }}</div>
                        <div class="fw-bold"><span dir="ltr">{{ number_format($product->stock_quantity * $product->purchase_price, 2, ',', ' ') }} {{ __('app.currency') }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">{{ __('app.purchases_history') }}
                        <span class="badge bg-primary ms-1">{{ $product->purchases->count() }}</span>
                    </h6>
                    <a href="{{ route('products.buy', $product) }}" class="btn btn-sm btn-success">
                        <i class="bi bi-cart-plus me-1"></i>{{ __('app.btn_new_purchase') }}
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>{{ __('app.col_qty') }}</th>
                                <th>{{ __('app.col_date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->purchases->sortByDesc('purchase_date') as $purchase)
                            <tr>
                                <td class="ps-4 text-muted">{{ $purchase->id }}</td>
                                <td class="fw-semibold">{{ $purchase->quantity }}</td>
                                <td>{{ $purchase->purchase_date->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">{{ __('app.no_purchases') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
