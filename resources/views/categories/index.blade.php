@extends('layouts.header')

@section('title', 'Categories')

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
    background:black;
    color: #fff;
}

.pagination-wrapper .page-link:hover {
    background: black;
    color: #fff;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="fw-bold text-dark">Categories</h1>
        <p class="text-muted mb-0">Manage your product categories</p>
    </div>

    <div class="d-flex gap-2">

        <input type="text" id="search" class="form-control shadow-sm" placeholder="Search category...">

        <button class="btn btn-primary shadow" onclick="openCreateModal()">
            Add Category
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
                        <th class="p-3">Category Name</th>
                        <th class="p-3">Type</th>
                        <th class="p-3">Subcategory</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $key => $category)

                        <tr>
                            <td class="p-3">
                                {{ $categories->firstItem() + $key }}
                            </td>

                            <td>
    @if($category->image)
        <img src="{{ asset('uploads/categories/'.$category->image) }}"
             width="60"
             height="60"
             style="object-fit:cover;border-radius:8px;">
    @endif
</td>

                            <td class="p-3 fw-semibold">
                                {{ $category->name }}
                            </td>
                            <td class="p-3">
                                @if($category->parent_id)
                                    <span class="badge bg-info">Sub Category</span>
                                @else
                                    <span class="badge bg-dark">Main Category</span>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $category->parent->name ?? '-' }}
                            </td>

                            <td class="p-3 text-center">

                                <button class="btn btn-success btn-sm"
                                    onclick="openEditModal('{{ $category->id }}','{{ $category->name }}','{{ $category->parent_id ?? ''}}')">
                                    Edit
                                </button>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="d-inline deleteForm">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center p-5 text-muted">
                                No Categories Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ================= CUSTOM PAGINATION ================= -->
        @if ($categories->hasPages())

        <div class="d-flex justify-content-center p-4 pagination-wrapper">

            <nav>
                <ul class="pagination mb-0">

                    {{-- Previous --}}
                    @if ($categories->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">Previous</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $categories->previousPageUrl() }}">
                                Previous
                            </a>
                        </li>
                    @endif

                    {{-- Pages --}}
                    @for ($i = 1; $i <= $categories->lastPage(); $i++)
                        <li class="page-item {{ $categories->currentPage() == $i ? 'active' : '' }}">
                            <a class="page-link" href="{{ $categories->url($i) }}">
                                {{ $i }}
                            </a>
                        </li>
                    @endfor

                    @if ($categories->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $categories->nextPageUrl() }}">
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

    </div>

</div>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="categoryModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header">
                <h5 id="modalTitle">Add Category</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

              <form id="categoryForm" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="_method" id="methodField">

    <div class="mb-3">
        <label>Category Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Category Image</label>
     <input type="file" name="image"
       class="form-control @error('image') is-invalid @enderror">
       @error('image')
    <div class="text-danger mt-1">{{ $message }}</div>
@enderror
    </div>

    <div class="mb-3">
        <label>Parent Category (Optional)</label>

        <select name="parent_id" id="parent_id" class="form-control">
            <option value="">-- Main Category --</option>

            @foreach(\App\Models\Category::whereNull('parent_id')->get() as $cat)
                <option value="{{ $cat->id }}">
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary w-100">
        Save
    </button>
</form>

            </div>

        </div>

    </div>

</div>

@endsection

@section('scripts')
<script>

$(function() {
    const modal = new bootstrap.Modal(document.getElementById('categoryModal'));
    const form = document.getElementById('categoryForm');

    /* CREATE */
    window.openCreateModal = function() {
        document.getElementById('modalTitle').innerText = "Add Category";
        form.action = "{{ route('categories.store') }}";
        document.getElementById('methodField').value = "";
        document.getElementById('name').value = "";
        modal.show();
    }

    /* EDIT */
   window.openEditModal = function(id, name, parent_id = '') {
    document.getElementById('modalTitle').innerText = "Update Category";
    form.action = `/categories/${id}`;
    document.getElementById('methodField').value = "PUT";
    document.getElementById('name').value = name;

    document.getElementById('parent_id').value = parent_id;

    modal.show();
}

    /* DELETE SWEETALERT */
    $(document).on('submit', '.deleteForm', function(e) {
        e.preventDefault();

        const form = this;

        Swal.fire({
            title: 'Are you sure?',
            text: "This category will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    /* SEARCH */
    $('#search').on('keyup', function(){
        let search = $(this).val();

        $.ajax({
            url: "/categories?search=" + search,
            success: function(data){
                let html = $(data).find('#table-data').html();
                $('#table-data').html(html);
            }
        });
    });
});

</script>

@endsection