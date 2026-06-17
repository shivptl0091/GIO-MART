@extends('layouts.header')

@section('title', 'Brands')

@section('content')

<style>
.pagination-wrapper .page-link {
    border-radius: 10px !important;
    margin: 0 3px;
    border: none;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    color: #333;
}

.pagination-wrapper .page-item.active .page-link {
    background: black;
    color: #fff;
}

.pagination-wrapper .page-link:hover {
    background: black;
    color: #fff;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="fw-bold text-dark">Brands</h1>
        <p class="text-muted mb-0">Manage your product brands</p>
    </div>

    <div class="d-flex gap-2">

       <form action="{{ route('brands.index') }}" method="GET">

    <input type="text"
           name="search"
             id="search"
           value="{{ request('search') }}"
           class="form-control shadow-sm"
           placeholder="Search brand...">

</form> 
        <button class="btn btn-primary shadow"
                onclick="openCreateModal()">
            Add Brand
        </button>

    </div>

</div>

<div class="card border-0 shadow-lg rounded-4">

    <div class="card-body p-0">

        <div id="table-data" class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">

                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Image</th>
                        <th class="p-3">Brand Name</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>

                </thead>
<div id="table-data" class="table-responsive">
                <tbody>

                    @forelse($brands as $key => $brand)

                    <tr>

                        <td class="p-3">
                            {{ $brands->firstItem() + $key }}
                        </td>

                        <td class="p-3">

                            @if($brand->image)

                                <img src="{{ asset('uploads/brands/'.$brand->image) }}"
                                     width="60"
                                     height="60"
                                     class="rounded shadow">

                            @else

                                <span class="text-muted">
                                    No Image
                                </span>

                            @endif

                        </td>

                        <td class="p-3 fw-semibold">
                            {{ $brand->name }}
                        </td>

                        <td class="p-3">

                            @if($brand->status)

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        <td class="p-3 text-center">

                            <button
                                class="btn btn-success btn-sm"

                                onclick="openEditModal(
                                   '{{ $brand->id }}',
'{{ $brand->name }}',
'{{ $brand->status }}',
'{{ asset('uploads/brands/'.$brand->image) }}'
                                )">

                                Edit

                            </button>

                            <form action="{{ route('brands.destroy',$brand->id) }}"
                                  method="POST"
                                  class="d-inline deleteForm">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5"
                            class="text-center p-5 text-muted">

                            No Brands Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}

        @if($brands->hasPages())

        <div class="d-flex justify-content-center p-4 pagination-wrapper">

            <nav>

                <ul class="pagination mb-0">

                    @if($brands->onFirstPage())

                        <li class="page-item disabled">
                            <span class="page-link">
                                Previous
                            </span>
                        </li>

                    @else

                        <li class="page-item">

                            <a class="page-link"
                               href="{{ $brands->previousPageUrl() }}">

                                Previous

                            </a>

                        </li>

                    @endif

                    @for($i = 1; $i <= $brands->lastPage(); $i++)

                        <li class="page-item {{ $brands->currentPage() == $i ? 'active' : '' }}">

                            <a class="page-link"
                               href="{{ $brands->url($i) }}">

                                {{ $i }}

                            </a>

                        </li>

                    @endfor

                    @if($brands->hasMorePages())

                        <li class="page-item">

                            <a class="page-link"
                               href="{{ $brands->nextPageUrl() }}">

                                Next

                            </a>

                        </li>

                    @else

                        <li class="page-item disabled">

                            <span class="page-link">
                                Next
                            </span>

                        </li>

                    @endif

                </ul>

            </nav>

        </div>

        @endif

    </div>

</div>

<!-- Modal -->

<div class="modal fade" id="brandModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header">

                <h5 id="modalTitle">
                    Add Brand
                </h5>

                <button class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <form id="brandForm"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <input type="hidden"
                           name="_method"
                           id="methodField">

                    <div class="mb-3">

                        <label>
                            Brand Name
                        </label>

 <input type="text"
       name="name"
       id="name"
       value="{{ old('name') }}"
       class="form-control @error('name') is-invalid @enderror">
                    </div>
@error('name')

<div class="text-danger">

    {{ $message }}

</div>

@enderror

<div class="mb-3 text-center">

    <img id="previewImage"
         src=""
         width="100"
         class="rounded shadow d-none">

</div>
                    <div class="mb-3">

                        <label>
                            Brand Image
                        </label>

                        <input type="file"
                               name="image"
                                onchange="previewImage(event)"
                               class="form-control">

                    </div>
                    <input type="hidden" name="old_image" id="old_image">

                    <div class="mb-3">

                        <label>
                            Status
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>

                    <button class="btn btn-primary w-100">
                        Save Brand
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

@section('scripts')
@if(session('success'))
<script>
Swal.fire({
    title: "Success!",
    text: "{{ session('success') }}",
    icon: "success",
    confirmButtonColor: "#3085d6",
    confirmButtonText: "OK"
});
</script>
@endif

    <script>
$('#search').on('keyup', function () {

    let search = $(this).val();

    $.ajax({
        url: "{{ route('brands.index') }}",
        type: "GET",
        data: {
            search: search
        },
        success: function (data) {

            let html = $(data).find('#table-data').html();

            $('#table-data').html(html);
        }
    });

});

$(function() {

    const modal = new bootstrap.Modal(
        document.getElementById('brandModal')
    );

    // Image Preview
    window.previewImage = function(event)
    {
        let output = document.getElementById('previewImage');

        output.src = URL.createObjectURL(
            event.target.files[0]
        );

        output.classList.remove('d-none');
    }

    // Create
    window.openCreateModal = function()
    {
        $('#modalTitle').text('Add Brand');

        $('#brandForm').attr(
            'action',
            "{{ route('brands.store') }}"
        );

        $('#methodField').val('');

        $('#name').val('');

        $('#status').val(1);

        $('#previewImage')
            .attr('src','')
            .addClass('d-none');

        modal.show();
    }

    // Edit
    window.openEditModal = function(
        id,
        name,
        status,
        image
    )
    {
        $('#modalTitle').text(
            'Update Brand'
        );

        $('#brandForm').attr(
            'action',
            '/brands/' + id
        );

        $('#methodField').val('PUT');

        $('#name').val(name);

        $('#status').val(status);

        if(image)
        {
            $('#previewImage')
                .attr('src', image)
                .removeClass('d-none');
        }
        else
        {
            $('#previewImage')
                .attr('src','')
                .addClass('d-none');
        }

        modal.show();
    }

    // Delete
    $(document).on(
        'submit',
        '.deleteForm',
        function(e)
        {
            e.preventDefault();

            const form = this;

            Swal.fire({
                title: 'Are you sure?',
                text: 'Brand will be deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes Delete'
            })
            .then((result) => {

                if(result.isConfirmed)
                {
                    form.submit();
                }

            });
        }
    );

});

</script>
@endsection