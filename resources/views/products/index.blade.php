@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.products_title') }}</h2>
        <p class="text-muted mb-0">{{ $products->total() }} {{ __('app.products_count') }}</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> {{ __('app.btn_new_product') }}
    </a>
</div>

<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-2">
            <input type="text" class="form-control" name="search"
                   placeholder="{{ __('app.search_placeholder') }}"
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
            @if(request('search'))
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>{{ __('app.clear_search') }}
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">{{ __('app.col_photo') }}</th>
                        <th>{{ __('app.name_label') }}</th>
                        <th>{{ __('app.col_category') }}</th>
                        <th>{{ __('app.col_buy_price') }}</th>
                        <th>{{ __('app.col_sell_price_list') }}</th>
                        <th>{{ __('app.col_risk_qty') }}</th>
                        <th>{{ __('app.col_current_stock') }}</th>
                        <th>{{ __('app.col_status') }}</th>
                        <th class="text-end pe-4">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-4">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="product-thumb">
                            @else
                                <div class="product-thumb-placeholder"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td><span class="badge bg-secondary rounded-pill">{{ $product->category->name }}</span></td>
                        <td><span dir="ltr">{{ number_format($product->purchase_price, 2, ',', ' ') }} {{ __('app.currency') }}</span></td>
                        <td><span dir="ltr">{{ number_format($product->selling_price, 2, ',', ' ') }} {{ __('app.currency') }}</span></td>
                        <td class="text-muted">{{ $product->minimum_stock }}</td>
                        <td>
                            <span class="fw-bold {{ $product->isCriticalStock() ? 'text-danger' : 'text-success' }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                        <td>
                            @if($product->isCriticalStock())
                                <span class="badge bg-danger">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ __('app.badge_critical') }}
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>{{ __('app.badge_normal') }}
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('products.buy', $product) }}" class="btn btn-sm btn-success me-1">
                                <i class="bi bi-cart-plus me-1"></i>{{ __('app.btn_buy') }}
                            </a>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('{{ __('app.confirm_delete_product') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-box fs-2 d-block mb-2"></i>
                            {{ __('app.products_empty') }}
                            @if(request('search'))
                                <a href="{{ route('products.index') }}">{{ __('app.clear_search_link') }}</a>
                            @else
                                <a href="{{ route('products.create') }}">{{ __('app.add_first') }}</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer bg-white py-3">{{ $products->links() }}</div>
    @endif
</div>
@endsection
