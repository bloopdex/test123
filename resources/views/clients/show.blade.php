@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ $client->name }}</h2>
        <p class="text-muted mb-0">{{ __('app.client_card') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> {{ __('app.btn_edit') }}
        </a>
        <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i> {{ __('app.back') }}
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                         style="width:56px;height:56px;font-size:1.3rem;">
                        {{ strtoupper(substr($client->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold fs-5">{{ $client->name }}</div>
                        <div class="text-muted small">{{ __('app.client_number') }} {{ $client->id }}</div>
                    </div>
                </div>
                <dl class="row mb-0">
                    <dt class="col-4 text-muted small">{{ __('app.phone_label') }}</dt>
                    <dd class="col-8">
                        <a href="tel:{{ $client->phone }}" class="text-decoration-none">
                            <i class="bi bi-telephone me-1"></i>{{ $client->phone }}
                        </a>
                    </dd>
                    <dt class="col-4 text-muted small">{{ __('app.address_label') }}</dt>
                    <dd class="col-8">{{ $client->address ?? '—' }}</dd>
                    <dt class="col-4 text-muted small">{{ __('app.created_at') }}</dt>
                    <dd class="col-8">{{ $client->created_at->format('d/m/Y') }}</dd>
                    <dt class="col-4 text-muted small">{{ __('app.updated_at') }}</dt>
                    <dd class="col-8 mb-0">{{ $client->updated_at->format('d/m/Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Factures du client --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0" style="color:#1a1a2e;">
                        <i class="bi bi-receipt me-2" style="color:#e2b96a;"></i>{{ __('app.client_invoices') }}
                    </h5>
                    <span class="badge bg-secondary rounded-pill">{{ $client->invoices->count() }}</span>
                </div>

                @if($client->invoices->isEmpty())
                    <p class="text-muted text-center py-3 mb-0">{{ __('app.client_no_invoices') }}</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($client->invoices as $invoice)
                            <a href="{{ route('sales.show', $invoice) }}"
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <span class="fw-bold" style="color:#0f3460;">{{ $invoice->invoice_number }}</span>
                                    <small class="text-muted d-block">{{ $invoice->sale_date->format('d/m/Y') }}</small>
                                </div>
                                <span class="fw-bold">
                                    <span dir="ltr">{{ number_format($invoice->total_amount, 2, ',', ' ') }} {{ __('app.currency') }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
