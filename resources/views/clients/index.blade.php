@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.clients_title') }}</h2>
        <p class="text-muted mb-0">{{ $clients->total() }} {{ __('app.clients_count') }}</p>
    </div>
    <a href="{{ route('clients.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> {{ __('app.btn_new_client') }}
    </a>
</div>

{{-- Barre de recherche --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form action="{{ route('clients.index') }}" method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search"
                       class="form-control border-start-0"
                       placeholder="{{ __('app.search_client_placeholder_input') }}"
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>{{ __('app.search_btn') }}
                </button>
                @if(request('search'))
                    <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg me-1"></i>{{ __('app.clear_search') }}
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>{{ __('app.name_label') }}</th>
                        <th>{{ __('app.col_phone') }}</th>
                        <th>{{ __('app.col_address') }}</th>
                        <th>{{ __('app.created_at') }}</th>
                        <th class="text-end pe-4">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td class="ps-4 text-muted">{{ $client->id }}</td>
                        <td class="fw-semibold">{{ $client->name }}</td>
                        <td>
                            <a href="tel:{{ $client->phone }}" class="text-decoration-none">
                                <i class="bi bi-telephone me-1 text-muted"></i>{{ $client->phone }}
                            </a>
                        </td>
                        <td class="text-muted">{{ Str::limit($client->address, 40) ?? '—' }}</td>
                        <td class="text-muted small">{{ $client->created_at->format('d/m/Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-secondary me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('{{ __('app.confirm_delete_client') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            {{ __('app.clients_empty') }}
                            <a href="{{ route('clients.create') }}">{{ __('app.add_first_client') }}</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($clients->hasPages())
    <div class="card-footer bg-white py-3">{{ $clients->links() }}</div>
    @endif
</div>
@endsection
