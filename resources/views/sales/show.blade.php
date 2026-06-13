@extends('layouts.app')

@section('content')
{{-- Boutons d'action (masqués à l'impression) --}}
<div class="d-print-none d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.invoice_title') }} {{ $invoice->invoice_number }}</h2>
        <p class="text-muted mb-0">{{ __('app.invoice_date') }} {{ $invoice->sale_date->format('d/m/Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>{{ __('app.back') }}
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer me-1"></i>{{ __('app.btn_print') }}
        </button>
    </div>
</div>

{{-- Facture --}}
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card" id="printableInvoice">
            <div class="card-body p-5">
                {{-- En-tête facture --}}
                <div class="row mb-5">
                    <div class="col-6">
                        <h3 class="fw-extrabold mb-1" style="color:#1a1a2e; font-size:1.6rem;">
                            <i class="bi bi-gem me-2" style="color:#e2b96a;"></i>{{ __('app.app_name') }}
                        </h3>
                        <p class="text-muted mb-0 small">{{ __('app.app_subtitle') }}</p>
                        <p class="text-muted mb-0 small">{{ __('app.app_tagline') }}</p>
                    </div>
                    <div class="col-6 text-end">
                        <h4 class="fw-extrabold mb-1" style="color:#0f3460; letter-spacing:2px;">
                            {{ __('app.invoice_label') }}
                        </h4>
                        <p class="fw-bold mb-0" style="font-size:1.2rem; color:#e2b96a;">
                            {{ $invoice->invoice_number }}
                        </p>
                        <p class="text-muted small mb-0">
                            {{ __('app.invoice_date_label') }} : {{ $invoice->sale_date->format('d/m/Y') }}
                        </p>
                    </div>
                </div>

                {{-- Adresses --}}
                <div class="row mb-4">
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <small class="text-muted text-uppercase fw-bold d-block mb-2">{{ __('app.billed_from') }}</small>
                            <p class="fw-bold mb-1">{{ __('app.app_name') }}</p>
                            <p class="text-muted small mb-0">{{ __('app.company_address') }}</p>
                            <p class="text-muted small mb-0">{{ __('app.company_phone') }}</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded-3 p-3">
                            <small class="text-muted text-uppercase fw-bold d-block mb-2">{{ __('app.billed_to') }}</small>
                            <p class="fw-bold mb-1">{{ $invoice->client->name }}</p>
                            @if($invoice->client->phone)
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-telephone me-1"></i>{{ $invoice->client->phone }}
                                </p>
                            @endif
                            @if($invoice->client->address)
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $invoice->client->address }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tableau des articles --}}
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center" style="width:60px;">#</th>
                                <th>{{ __('app.col_product') }}</th>
                                <th class="text-center">{{ __('app.col_qty') }}</th>
                                <th class="text-end">{{ __('app.col_unit_price') }}</th>
                                <th class="text-end">{{ __('app.col_line_total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $index => $item)
                            <tr>
                                <td class="text-center text-muted">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $item->product->name }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end text-muted">
                                    <span dir="ltr">{{ number_format($item->unit_price, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                </td>
                                <td class="text-end fw-bold">
                                    <span dir="ltr">{{ number_format($item->total_price, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Totaux --}}
                <div class="row mb-4">
                    <div class="col-7">
                        @if($invoice->notes)
                            <div class="bg-light rounded-3 p-3">
                                <small class="text-muted text-uppercase fw-bold d-block mb-1">{{ __('app.notes_label') }}</small>
                                <p class="mb-0 small">{{ $invoice->notes }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="{{ $invoice->notes ? 'col-5' : 'col-5 offset-7' }}">
                        <div class="border rounded-3 p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">{{ __('app.subtotal') }}</span>
                                <span class="fw-semibold">
                                    <span dir="ltr">{{ number_format($invoice->total_amount, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 border-top">
                                <span class="fw-bold fs-5" style="color:#1a1a2e;">{{ __('app.total_label') }}</span>
                                <span class="fw-bold fs-5" style="color:#0f3460;">
                                    <span dir="ltr">{{ number_format($invoice->total_amount, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pied de facture --}}
                <div class="border-top pt-3 text-center">
                    <p class="text-muted small mb-1">{{ __('app.invoice_thanks') }}</p>
                    <p class="text-muted small mb-0">{{ __('app.invoice_footer') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Styles d'impression --}}
<style>
    @media print {
        body { background: #fff !important; }
        .sidebar, .topbar, footer, .d-print-none { display: none !important; }
        .main-content { margin: 0 !important; width: 100% !important; }
        .page-content { padding: 0 !important; }
        .card { box-shadow: none !important; border: none !important; }
        .card-body { padding: 0 !important; }
    }
</style>
@endsection
