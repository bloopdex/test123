@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.edit_product_title') }}</h2>
        <p class="text-muted mb-0">{{ $product->name }}</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i> {{ __('app.back') }}
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="form-label fw-semibold">{{ __('app.field_product_name') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $product->name) }}" autofocus>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="category_id" class="form-label fw-semibold">{{ __('app.field_category') }} <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                <option value="">{{ __('app.select_placeholder') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="purchase_price" class="form-label fw-semibold">{{ __('app.field_buy_price') }} ({{ __('app.currency') }}) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('purchase_price') is-invalid @enderror"
                                   id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}">
                            @error('purchase_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="selling_price" class="form-label fw-semibold">{{ __('app.field_sell_price') }} ({{ __('app.currency') }}) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('selling_price') is-invalid @enderror"
                                   id="selling_price" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}">
                            @error('selling_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="stock_quantity" class="form-label fw-semibold">{{ __('app.field_stock_qty') }} <span class="text-danger">*</span></label>
                            <input type="number" min="0" class="form-control @error('stock_quantity') is-invalid @enderror"
                                   id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}">
                            @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="minimum_stock" class="form-label fw-semibold">{{ __('app.field_min_stock') }} <span class="text-danger">*</span></label>
                            <input type="number" min="0" class="form-control @error('minimum_stock') is-invalid @enderror"
                                   id="minimum_stock" name="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock) }}">
                            @error('minimum_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('app.field_status') }}</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                       value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">{{ __('app.field_active') }}</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label fw-semibold">{{ __('app.field_image') }}</label>
                            @if($product->image)
                                <div class="mb-2 d-flex align-items-center gap-3">
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                         style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                                    <span class="text-muted small">{{ __('app.current_image_note') }}</span>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                   id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif">
                            <div class="form-text">{{ __('app.field_image_hint') }}</div>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 pt-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i> {{ __('app.save_changes') }}
                                </button>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">{{ __('app.cancel') }}</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
