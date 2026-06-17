@extends('layouts.header')

@section('title', 'products')

@section('content')

<style>
.is-invalid{
    border-color: #dc3545 !important;
}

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
        <h1 class="fw-bold text-dark">Products</h1>
        <p class="text-muted mb-0">Manage your products</p>
    </div>

    <div class="d-flex gap-2">

       <form action="{{ route('products.index') }}" method="GET">

    <input type="text"
           name="search"
             id="search"
           value="{{ request('search') }}"
           class="form-control shadow-sm"
           placeholder="Search products...">

</form> 
        <button class="btn btn-primary shadow"
                onclick="openCreateModal()">
            Add products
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
    <th>Image</th>
    <th>Product Name</th>
    <th>Category</th>
    <th>Subcategory</th>
    <th>Brand</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Status</th>
    <th>Action</th>
</tr>

                </thead>
              <tbody>

@forelse($products as $key => $product)

<tr>

    <td>
        {{ $products->firstItem() + $key }}
    </td>

   <td>
    @if($product->images->count())
        @foreach($product->images as $img)
            <img src="{{ asset('uploads/products/'.$img->image) }}"
                 width="50"
                 height="50"
                 class="rounded shadow me-1 mb-1">
        @endforeach
    @else
        No Image
    @endif
</td>

    <td>
        {{ $product->name }}
    </td>

    <td>
        {{ $product->category->name ?? '-' }}
    </td>
<td>
    {{ $product->subcategory->name ?? '-' }}
</td>
    <td>
        {{ $product->brand->name ?? '-' }}
    </td>

    <td>
        ₹{{ $product->price }}
    </td>

   <td>
    {{ $product->stock->quantity ?? 0 }}

    <br>

    @if($product->isOutOfStock())
        <span class="badge bg-danger mt-1">Out of Stock</span>
    @else
        <span class="badge bg-success mt-1">In Stock</span>
    @endif
</td>

    <td>

        @if($product->status)

            <span class="badge bg-success">
                Active
            </span>

        @else

            <span class="badge bg-danger">
                Inactive
            </span>

        @endif

    </td>

    <td>

       <button
    class="btn btn-success btn-sm"
    data-images='@json($product->images->map(fn($img) => asset("uploads/products/".$img->image)))'
    onclick="openEditModal(
        '{{ $product->id }}',
        '{{ $product->name }}',
        '{{ $product->category_id }}',
        '{{ $product->subcategory_id }}',
        '{{ $product->brand_id }}',
        '{{ $product->price }}',
       {{ $product->stock->quantity ?? 0 }},
        '{{ $product->status }}',
        this.dataset.images
    )"
>
    Edit
</button>

        <form action="{{ route('products.destroy',$product->id) }}"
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
    <td colspan="9" class="text-center">
        No Products Found
    </td>
</tr>

@endforelse

</tbody>

            </table>

        </div>

        {{-- Pagination --}}

        @if($products->hasPages())

        <div class="d-flex justify-content-center p-4 pagination-wrapper">

            <nav>

                <ul class="pagination mb-0">

                    @if($products->onFirstPage())

                        <li class="page-item disabled">
                            <span class="page-link">
                                Previous
                            </span>
                        </li>

                    @else

                        <li class="page-item">

                            <a class="page-link"
                               href="{{ $products->previousPageUrl() }}">
                                Previous
                            </a>

                        </li>

                    @endif

                    @for($i = 1; $i <= $products->lastPage(); $i++)

                        <li class="page-item {{ $products->currentPage() == $i ? 'active' : '' }}">

                            <a class="page-link"
                               href="{{ $products->url($i) }}">

                                {{ $i }}

                            </a>
                        </li>

                    @endfor

                    @if($products->hasMorePages())
                        <li class="page-item">
                            <a class="page-link"
                               href="{{ $products->nextPageUrl() }}">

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
<div class="modal fade" id="productsModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header">

                <h5 id="modalTitle">Add Product</h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <form id="productsForm"
                      method="POST"
                      enctype="multipart/form-data"
                     novalidate >

                    @csrf
                    <input type="hidden" name="_method" id="methodField">

                    {{-- NAME --}}
                    <div class="mb-3">
                        <label>Product Name</label>
                        <input type="text" name="name" id="name" class="form-control" >
                    </div>

                  {{-- CATEGORY --}}
<div class="mb-3">
    <label>Category</label>
    <select name="category_id" id="category_id" class="form-select" >
        <option value="">Select Category</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- SUBCATEGORY --}}
<div class="mb-3">
    <label>Subcategory</label>
    <select id="subcategory_id" name="subcategory_id" class="form-select">
        <option value="">Select Subcategory</option>
    </select>
</div>
                    {{-- BRAND --}}
                    <div class="mb-3">
                        <label>Brand</label>
                        <select name="brand_id" id="brand_id" class="form-select" >
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PRICE --}}
                    <div class="mb-3">
                        <label>Price</label>
                        <input type="number" name="price" id="price" class="form-control" >
                    </div>

                    {{-- STOCK --}}
                    <div class="mb-3">
                        <label>Stock</label>
                        <input type="number" name="stock" id="stock" class="form-control" >
                    </div>

                    {{-- IMAGE --}}
                    <div class="mb-3">
                        <label>Product Image</label>
                        <input type="file" name="images[]" class="form-control" multiple
                               onchange="previewImage(event)">
                    </div>

                    <div class="mb-3 text-center">
                        <div id="previewImages" class="d-flex flex-wrap gap-2 justify-content-center"></div>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="status" class="form-select" >
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <button class="btn btn-primary w-100">
                        Save Product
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
        let selectedSubcategory = null;

        $(document).on('click', '.editBtn', function () {

    openEditModal(
        $(this).data('id'),
        $(this).data('name'),
        $(this).data('category'),
        $(this).data('subcategory'),
        $(this).data('brand'),
        $(this).data('price'),
        $(this).data('stock'),
        $(this).data('status'),
        $(this).data('image')
    );

});

$('#search').on('keyup', function () {

    let search = $(this).val();

    $.ajax({
        url: "{{ route('products.index') }}",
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
        document.getElementById('productsModal')
    );

    window.renderPreviewImages = function(images)
    {
        let container = document.getElementById('previewImages');
        container.innerHTML = '';

        if (!images || !images.length) {
            return;
        }

        images.forEach(function(src) {
            let img = document.createElement('img');
            img.src = src;
            img.width = 100;
            img.height = 100;
            img.className = 'rounded shadow';
            img.style.objectFit = 'cover';
            container.appendChild(img);
        });
    }

    // Image Preview
    window.previewImage = function(event)
    {
        let files = event.target.files;
        let container = document.getElementById('previewImages');
        container.innerHTML = '';

        if (!files || !files.length) {
            return;
        }

        Array.from(files).forEach(function(file) {
            let img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.width = 100;
            img.height = 100;
            img.className = 'rounded shadow';
            img.style.objectFit = 'cover';
            container.appendChild(img);
        });
    }

    // Create
    window.openCreateModal = function()
    {
        $('.invalid-feedback').remove();
        $('.is-invalid').removeClass('is-invalid');

        $('#productsForm')[0].reset();
        selectedSubcategory = null;
        $('#subcategory_id').html('<option value="">Select Subcategory</option>');

        $('#modalTitle').text('Add products');

        $('#productsForm').attr(
            'action',
            "{{ route('products.store') }}"
        );

        $('#methodField').val('');

        $('#previewImages').html('');

        modal.show();
    }

    // Edit

    window.openEditModal = function(
        id,
        name,
        category_id,
        subcategory_id,
        brand_id,
        price,
        stock,
        status,
        images
    )
    {
        $('.invalid-feedback').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('#modalTitle').text('Update Product');

        $('#productsForm').attr('action', '/products/' + id);
        $('#methodField').val('PUT');

        $('#name').val(name);
        $('#category_id').val(category_id).trigger('change');
        selectedSubcategory = subcategory_id;
        $('#brand_id').val(brand_id);
        $('#price').val(price);
        $('#stock').val(stock);
        $('#status').val(status);

        $('#previewImages').html('');

        if (typeof images === 'string') {
            try {
                images = JSON.parse(images);
            } catch (e) {
                images = [];
            }
        }

        if (images && images.length) {
            renderPreviewImages(images);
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
                text: 'Product will be deleted!',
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
$('#search').on('keyup', function () {

    let search = $(this).val();

    $.ajax({
        url: "{{ route('products.index') }}",
        type: "GET",
        data: { search: search },

        success: function (data) {

            let html = $(data).find('#table-data').html();

            $('#table-data').html(html);
        }
    });

});
// _________________
$('#category_id').on('change', function () {

    let id = $(this).val();

    if(!id){
        $('#subcategory_id').html('<option value="">Select Subcategory</option>');
        return;
    }

    $('#subcategory_id').html('<option>Loading...</option>');

    $.ajax({
        url: '/get-subcategories/' + id,
        type: 'GET',
        success: function (data) {

            let html = '<option value="">Select Subcategory</option>';

            $.each(data, function (i, item) {
                html += `<option value="${item.id}">${item.name}</option>`;
            });

            $('#subcategory_id').html(html);

            if (selectedSubcategory) {
                $('#subcategory_id').val(selectedSubcategory);
                selectedSubcategory = null;
            }
        },
        error: function () {
            $('#subcategory_id').html('<option>Error loading data</option>');
        }
    });

});

// _________________
$('#productsForm').on('submit', function(e){

    let valid = true;

    $('.invalid-feedback').remove();
    $('.is-invalid').removeClass('is-invalid');

  $('#productsForm input[type="text"], #productsForm input[type="number"], #productsForm select').each(function(){

    // Subcategory ne skip karo
    if($(this).attr('id') == 'subcategory_id'){
        return true;
    }

    if($(this).val() == '')
    {
        valid = false;

        $(this).addClass('is-invalid');

        $(this).after(
            '<div class="invalid-feedback d-block">Please fill out this field.</div>'
        );
    }
});

    if(!valid)
    {
        e.preventDefault();
        return false;
    }

});
</script>
@endsection