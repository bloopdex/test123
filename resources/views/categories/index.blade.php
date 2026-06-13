@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#1a1a2e;">{{ __('app.categories_title') }}</h2>
        <p class="text-muted mb-0">{{ $categories->total() }} {{ __('app.categories_count') }}</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> {{ __('app.btn_new_category') }}
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>{{ __('app.name_label') }}</th>
                        <th>{{ __('app.desc_label') }}</th>
                        <th>{{ __('app.col_products_count') }}</th>
                        <th>{{ __('app.created_at') }}</th>
                        <th class="text-end pe-4">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td class="ps-4 text-muted">{{ $category->id }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="text-muted">{{ $category->description ?? '—' }}</td>
                        <td>
                            <span class="badge bg-primary rounded-pill">{{ $category->products_count }}</span>
                        </td>
                        <td class="text-muted small">{{ $category->created_at->format('d/m/Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-outline-secondary me-1" title="{{ __('app.btn_view') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary me-1" title="{{ __('app.btn_edit') }}">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('{{ __('app.confirm_delete_category') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('app.btn_delete') }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-tags fs-2 d-block mb-2"></i>
                            {{ __('app.categories_empty') }}
                            <a href="{{ route('categories.create') }}">{{ __('app.add_first') }}</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())
    <div class="card-footer bg-white py-3">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
