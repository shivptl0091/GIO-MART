@extends('layouts.header')

@section('title', 'stock')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="fw-bold text-dark">Stock</h1>
        <p class="text-muted mb-0">Manage product stock</p>
    </div>

    <div class="d-flex gap-2">

        <input type="text"
               id="search"
               class="form-control shadow-sm"
               placeholder="Search product stock...">

        <button class="btn btn-primary shadow"
                onclick="openCreateModal()">
            Add Stock
        </button>

    </div>

</div>

<div class="card border-0 shadow-lg rounded-4">

    <div class="card-body p-0">

        <div id="table-data" class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($stocks as $key => $stock)

                <tr>

                    <td>{{ $stocks->firstItem() + $key }}</td>

                    <td>{{ $stock->product->name ?? '-' }}</td>

                    <td>  {{ $stock->quantity }}</td>

                    <td>

                        <button class="btn btn-success btn-sm"
                            onclick="openEditModal(
                                '{{ $stock->id }}',
                                '{{ $stock->product_id }}',
                                '{{ $stock->quantity }}'
                            )">
                            Edit
                        </button>

                        <form action="{{ route('stock.destroy', $stock->id) }}"
                              method="POST"
                              class="d-inline deleteForm">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center">No Stock Found</td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

     {{-- Pagination --}}
@if($stocks->hasPages())
<div class="d-flex justify-content-center p-4 pagination-wrapper">

    {{-- Laravel default pagination --}}
    {{ $stocks->appends(request()->query())->links() }}

    {{-- OPTIONAL custom pagination UI --}}
    <nav class="mt-3">

        <ul class="pagination mb-0">

            {{-- Previous --}}
            @if($stocks->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $stocks->previousPageUrl() }}">
                        Previous
                    </a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @for($i = 1; $i <= $stocks->lastPage(); $i++)
                <li class="page-item {{ $stocks->currentPage() == $i ? 'active' : '' }}">
                    <a class="page-link" href="{{ $stocks->url($i) }}">
                        {{ $i }}
                    </a>
                </li>
            @endfor

            {{-- Next --}}
            @if($stocks->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $stocks->nextPageUrl() }}">
                        Next
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Next</span>
                </li>
            @endif

        </ul>

    </nav>

</div>
@endif




<!-- MODAL -->
<div class="modal fade" id="stockModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 id="modalTitle">Add Stock</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="stockForm" method="POST">

                    @csrf
                    <input type="hidden" name="_method" id="methodField">

                    {{-- PRODUCT --}}
                    <div class="mb-3">
                        <label>Product</label>
                        <select name="product_id" id="product_id" class="form-select">
                            <option value="">Select Product</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- QUANTITY --}}
                    <div class="mb-3">
                        <label>Quantity</label>
                        <input type="number"
                               name="quantity"
                               id="quantity"
                               class="form-control">
                    </div>

                    <button class="btn btn-primary w-100">
                        Save Stock
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    let modal = new bootstrap.Modal(document.getElementById('stockModal'));
    
// ✅ MUST BE GLOBAL
window.openCreateModal = function()
{
    $('#stockForm')[0].reset();
    $('#modalTitle').text('Add Stock');
    
    $('#stockForm').attr('action', "{{ route('stock.store') }}");
    $('#methodField').val('');

    modal.show();
}

// ✅ MUST BE GLOBAL
window.openEditModal = function(id, product_id, quantity)
{
    $('#modalTitle').text('Update Stock');
    
    $('#stockForm').attr('action', '/stock/' + id);
    $('#methodField').val('PUT');

    $('#product_id').val(product_id);
    $('#quantity').val(quantity);
    
    modal.show();
}
</script>
@endsection