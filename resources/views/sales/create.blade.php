@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.new_sale_title') }}</h2>
        <p class="text-muted mb-0">{{ __('app.new_sale_subtitle') }}</p>
    </div>
    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>{{ __('app.back') }}
    </a>
</div>

@php $cart = session('cart', []); @endphp

<div class="row g-4">
    {{-- Colonne gauche — Ajout de produits + panier --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="color:#1a1a2e;">
                    <i class="bi bi-box-seam me-2" style="color:#e2b96a;"></i>{{ __('app.add_products_title') }}
                </h5>

                {{-- Ajout d'un produit --}}
                <form action="{{ route('sales.add-temp') }}" method="POST" class="row g-2 align-items-end mb-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">{{ __('app.select_product') }}</label>
                        <select name="product_id" id="productSelect" class="form-select" required>
                            <option value="">{{ __('app.select_placeholder') }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }}
                                    ({{ __('app.stock_label') }}: {{ $product->stock_quantity }}
                                    — <span dir="ltr">{{ number_format($product->selling_price, 2, ',', ' ') }} {{ __('app.currency') }}</span>)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">{{ __('app.quantity') }}</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg me-1"></i>{{ __('app.btn_add_to_cart') }}
                        </button>
                    </div>
                </form>

                {{-- Panier actuel --}}
                @if(!empty($cart))
                    <div class="table-responsive mt-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('app.col_product') }}</th>
                                    <th class="text-end">{{ __('app.col_unit_price') }}</th>
                                    <th class="text-center">{{ __('app.col_qty') }}</th>
                                    <th class="text-end">{{ __('app.col_line_total') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $cartTotal = 0; @endphp
                                @foreach($cart as $id => $item)
                                    @php $cartTotal += $item['total_price']; @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $item['name'] }}</td>
                                        <td class="text-end text-muted">
                                            <span dir="ltr">{{ number_format($item['unit_price'], 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                        </td>
                                        <td class="text-center fw-bold">{{ $item['quantity'] }}</td>
                                        <td class="text-end fw-bold">
                                            <span dir="ltr">{{ number_format($item['total_price'], 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('sales.remove-temp') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $id }}">
                                                <button class="btn btn-sm text-danger" title="{{ __('app.btn_remove') }}">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">{{ __('app.total_label') }}</td>
                                    <td class="text-end fw-bold" style="color:#0f3460; font-size:1.1rem;">
                                        <span dir="ltr">{{ number_format($cartTotal, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-cart fs-3 d-block mb-2"></i>
                        {{ __('app.cart_empty') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Colonne droite — Client + validation --}}
    <div class="col-lg-5">
        <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
            @csrf
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color:#1a1a2e;">
                        <i class="bi bi-person me-2" style="color:#e2b96a;"></i>{{ __('app.sale_details') }}
                    </h5>

                    <div class="mb-3">
                        <label for="client_id" class="form-label fw-semibold">{{ __('app.select_client') }} <span class="text-danger">*</span></label>
                        <select name="client_id" id="clientSelect" class="form-select @error('client_id') is-invalid @enderror" required>
                            <option value="">{{ __('app.select_client_placeholder') }}</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->name }} — {{ $client->phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold">{{ __('app.notes_label') }}</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control"
                                  placeholder="{{ __('app.notes_placeholder') }}">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Résumé --}}
                    <div class="bg-light rounded-3 p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">{{ __('app.total_items') }}</span>
                            <span class="fw-bold">{{ count($cart) }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold fs-5" style="color:#1a1a2e;">{{ __('app.total_amount') }}</span>
                            <span class="fw-bold fs-5" style="color:#0f3460;">
                                @php
                                    $grandTotal = array_sum(array_column($cart, 'total_price'));
                                @endphp
                                <span dir="ltr">{{ number_format($grandTotal, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3" {{ empty($cart) ? 'disabled' : '' }}>
                        <i class="bi bi-check-circle me-1"></i>{{ __('app.btn_confirm_sale') }}
                    </button>

                    @if(empty($cart))
                        <small class="text-muted d-block text-center mt-2">{{ __('app.add_products_first') }}</small>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tom Select avec recherche pour les produits
    new TomSelect('#productSelect', {
        placeholder: '{{ __("app.search_product_placeholder") }}',
        allowEmptyOption: true,
        create: false,
        sortField: { field: 'text', direction: 'asc' },
        render: {
            no_results: function () {
                return '<div class="text-muted p-2 small text-center">{{ __("app.no_results") }}</div>';
            }
        }
    });

    // Tom Select avec recherche pour les clients
    new TomSelect('#clientSelect', {
        placeholder: '{{ __("app.search_client_placeholder") }}',
        allowEmptyOption: true,
        create: false,
        sortField: { field: 'text', direction: 'asc' },
        render: {
            no_results: function () {
                return '<div class="text-muted p-2 small text-center">{{ __("app.no_results") }}</div>';
            }
        }
    });
});
</script>
@endpush
