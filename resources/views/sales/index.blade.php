@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.sales_title') }}</h2>
        <p class="text-muted mb-0">{{ __('app.sales_count', ['count' => $invoices->total()]) }}</p>
    </div>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">
        <i class="bi bi-cart-plus me-1"></i>{{ __('app.btn_new_sale') }}
    </a>
</div>

@if($invoices->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-receipt fs-1" style="color:#e2b96a;"></i>
            <h5 class="mt-3 fw-bold" style="color:#1a1a2e;">{{ __('app.sales_empty') }}</h5>
            <p class="text-muted">{{ __('app.sales_empty_hint') }}</p>
            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>{{ __('app.add_first_sale') }}
            </a>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">{{ __('app.col_invoice_number') }}</th>
                            <th>{{ __('app.col_client') }}</th>
                            <th>{{ __('app.col_date') }}</th>
                            <th class="text-end">{{ __('app.col_total') }}</th>
                            <th class="text-center">{{ __('app.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold" style="color:#0f3460;">{{ $invoice->invoice_number }}</span>
                            </td>
                            <td>{{ $invoice->client->name }}</td>
                            <td>{{ $invoice->sale_date->format('d/m/Y') }}</td>
                            <td class="text-end fw-bold">
                                <span dir="ltr">{{ number_format($invoice->total_amount, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('sales.show', $invoice) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="{{ __('app.btn_view') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('sales.destroy', $invoice) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('{{ __('app.confirm_delete_sale') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="{{ __('app.btn_delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $invoices->links() }}
    </div>
@endif
@endsection
