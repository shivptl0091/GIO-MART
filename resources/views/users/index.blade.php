@extends('layouts.header')

@section('title', 'users')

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
        <h1 class="fw-bold text-dark">users</h1>
        <p class="text-muted mb-0">Manage your users</p>
    </div>

    <div class="d-flex gap-2">

       <form action="{{ route('users.index') }}" method="GET">

    <input type="text"
           name="search"
             id="search"
           value="{{ request('search') }}"
           class="form-control shadow-sm"
           placeholder="Search users...">

</form> 
        <button class="btn btn-primary shadow"
                onclick="openCreateModal()">
            Add users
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
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
           <tbody>

@forelse($users as $key => $user)

<tr>

    <td>{{ $users->firstItem() + $key }}</td>

    <td>{{ $user->name }}</td>

    <td>{{ $user->email }}</td>

    <td>
        <span class="badge bg-info">
            {{ ucfirst($user->role) }}
        </span>
    </td>

    <td>
        @if($user->status)
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-danger">Inactive</span>
        @endif
    </td>

    <td>

        <button
            class="btn btn-success btn-sm"
            onclick="openEditModal(
                '{{ $user->id }}',
                '{{ $user->name }}',
                '{{ $user->email }}',
                '{{ $user->role }}',
                '{{ $user->status }}'
            )">
            Edit
        </button>

        <form action="{{ route('users.destroy',$user->id) }}"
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
    <td colspan="6" class="text-center">
        No Users Found
    </td>
</tr>

@endforelse

</tbody>

            </table>

        </div>

        {{-- Pagination --}}

        @if($users->hasPages())

        <div class="d-flex justify-content-center p-4 pagination-wrapper">

            <nav>

                <ul class="pagination mb-0">

                    @if($users->onFirstPage())

                        <li class="page-item disabled">
                            <span class="page-link">
                                Previous
                            </span>
                        </li>

                    @else

                        <li class="page-item">

                            <a class="page-link"
                               href="{{ $users->previousPageUrl() }}">
                                Previous
                            </a>

                        </li>

                    @endif

                    @for($i = 1; $i <= $users->lastPage(); $i++)

                        <li class="page-item {{ $users->currentPage() == $i ? 'active' : '' }}">

                            <a class="page-link"
                               href="{{ $users->url($i) }}">

                                {{ $i }}

                            </a>
                        </li>

                    @endfor

                    @if($users->hasMorePages())
                        <li class="page-item">
                            <a class="page-link"
                               href="{{ $users->nextPageUrl() }}">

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
<div class="modal fade" id="usersModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header">
                <h5 id="modalTitle">Add User</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

             <form id="usersForm" method="POST" novalidate>
                    @csrf

                          <input type="hidden" name="_method" id="methodField">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control">
                    </div>

                   <div class="mb-3">
    <label>Email</label>
    <input type="email"
           name="email"
           id="email"
           class="form-control"
           autocomplete="email">
</div>

                    <div class="mb-3">
                        <label>Password</label>
                   <input type="password"
       name="password"
       id="password"
       class="form-control"
       autocomplete="current-password">
       {{-- @error('password')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
@enderror --}}
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role"
                                id="role"
                                class="form-select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status"
                                id="status"
                                class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <button class="btn btn-primary w-100">
                        Save User
                    </button>

                </form>

            </div>
       </div>
</div>
</div> <!-- modal-dialog -->
</div> <!-- modal -->

@endsection

@section('scripts')

@if(session('success'))
<script>
Swal.fire({
    title: 'Success!',
    text: "{{ session('success') }}",
    icon: 'success',
    confirmButtonText: 'OK'
});
</script>
@endif

<script>
$(document).ready(function () {

    const modalElement = document.getElementById('usersModal');

    if(modalElement){
        window.modal = new bootstrap.Modal(modalElement);
    }

    // Add User
    window.openCreateModal = function () {

        $('#usersForm')[0].reset();

        $('#modalTitle').text('Add User');

        $('#usersForm').attr(
            'action',
            "{{ route('users.store') }}"
        );

        $('#methodField').val('');

        modal.show();
    };

    // Edit User
    window.openEditModal = function (
        id,
        name,
        email,
        role,
        status
    ) {

        $('#modalTitle').text('Update User');

        $('#usersForm').attr(
            'action',
            '/users/' + id
        );

        $('#methodField').val('PUT');

        $('#name').val(name);
        $('#email').val(email);
        $('#password').val('');
        $('#role').val(role);
        $('#status').val(status);

        modal.show();
    };

    // Search
  $('#search').on('keyup', function () {

    let search = $(this).val();

    $.ajax({
        url: "{{ route('users.index') }}",
        type: "GET",
        data: { search: search },
        success: function (data) {

            $('#table-data').html(
                $(data).find('#table-data').html()
            );

        }
    });

});

    // Delete Confirmation
    $(document).on('submit', '.deleteForm', function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Are you sure?',
            text: 'User will be deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes Delete'
        }).then((result) => {

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

    // Validation
    $('#usersForm').on('submit', function(e){

        let valid = true;

        $('.invalid-feedback').remove();
        $('.is-invalid').removeClass('is-invalid');

        $('#usersForm input:not([type="hidden"]), #usersForm select').each(function(){

            if(
                $(this).attr('id') === 'password' &&
                $('#methodField').val() === 'PUT'
            ){
                return true;
            }

       if($(this).val() === null || $(this).val() === '')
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

});
</script>

@endsection