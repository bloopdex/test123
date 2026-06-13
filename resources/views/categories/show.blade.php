@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ $category->name }}</h2>
        <p class="text-muted mb-0">{{ __('app.show_category_subtitle') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> {{ __('app.btn_edit') }}
        </a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i> {{ __('app.back') }}
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.5px;">{{ __('app.info_label') }}</h6>
                <dl class="mb-0">
                    <dt class="small text-muted">{{ __('app.name_label') }}</dt>
                    <dd class="fw-semibold mb-3">{{ $category->name }}</dd>
                    <dt class="small text-muted">{{ __('app.desc_label') }}</dt>
                    <dd class="mb-3">{{ $category->description ?? '—' }}</dd>
                    <dt class="small text-muted">{{ __('app.created_at') }}</dt>
                    <dd class="mb-0">{{ $category->created_at->format('d/m/Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-0">
                <div class="p-4 border-bottom">
                    <h6 class="fw-bold mb-0">{{ __('app.associated_products') }}
                        <span class="badge bg-primary ms-1">{{ $category->products->count() }}</span>
                    </h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">{{ __('app.name_label') }}</th>
                                <th>{{ __('app.col_sell_price') }}</th>
                                <th>{{ __('app.col_stock') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($category->products as $product)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none fw-semibold">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td><span dir="ltr">{{ number_format($product->selling_price, 2, ',', ' ') }} {{ __('app.currency') }}</span></td>
                                <td>{{ $product->stock_quantity }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">{{ __('app.no_products_in_cat') }}</td>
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
