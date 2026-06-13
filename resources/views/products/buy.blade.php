@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.buy_title') }}</h2>
        <p class="text-muted mb-0">{{ __('app.buy_subtitle') }}</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i> {{ __('app.back_to_products') }}
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.5px;">{{ __('app.selected_product') }}</h6>
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                             style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
                    @else
                        <div class="rounded-3 bg-light d-flex align-items-center justify-content-center"
                             style="width:70px;height:70px;">
                            <i class="bi bi-image text-muted fs-4"></i>
                        </div>
                    @endif
                    <div>
                        <div class="fw-bold fs-5">{{ $product->name }}</div>
                        <div class="text-muted small">{{ $product->category->name }}</div>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="rounded-3 bg-light p-3 text-center">
                            <div class="text-muted small">{{ __('app.buy_price_label') }}</div>
                            <div class="fw-bold"><span dir="ltr">{{ number_format($product->purchase_price, 2, ',', ' ') }} {{ __('app.currency') }}</span></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="rounded-3 p-3 text-center {{ $product->isCriticalStock() ? 'bg-danger bg-opacity-10' : 'bg-light' }}">
                            <div class="text-muted small">{{ __('app.buy_stock_label') }}</div>
                            <div class="fw-bold {{ $product->isCriticalStock() ? 'text-danger' : '' }}">
                                {{ $product->stock_quantity }}
                                @if($product->isCriticalStock())
                                    <i class="bi bi-exclamation-triangle ms-1"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">{{ __('app.qty_to_buy_title') }}</h6>
                <form action="{{ route('products.purchase', $product) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="quantity" class="form-label fw-semibold">
                            {{ __('app.buy_qty_field') }} <span class="text-danger">*</span>
                        </label>
                        <input type="number" min="1"
                               class="form-control form-control-lg @error('quantity') is-invalid @enderror"
                               id="quantity" name="quantity" value="{{ old('quantity', 1) }}"
                               placeholder="{{ __('app.qty_placeholder') }}" autofocus>
                        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">
                            {{ __('app.after_purchase') }}
                            <strong id="new-stock">{{ $product->stock_quantity + 1 }}</strong>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-check-circle me-2"></i> {{ __('app.btn_confirm_buy') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('quantity').addEventListener('input', function () {
    const current = {{ $product->stock_quantity }};
    const qty = parseInt(this.value) || 0;
    document.getElementById('new-stock').textContent = current + qty;
});
</script>
@endsection
