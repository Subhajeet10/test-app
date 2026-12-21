@extends('layouts.app')

@section('title', 'User management')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    <div class="panel">
        <a href="{{ url('admin/users/add') }}" class="btn btn-primary" id="addUserBtn">Add user</a>

        <div class="table-responsive">
            <table class="table table-hover w-100" id="usersTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Admin ID</th>
                        <th>Full name</th>
                        <th>Email address</th>
                        <th>Admin type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->admin_id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge text-bg-light border">{{ $user->admin_type }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ url('admin/users/edit/'.$user->id) }}" class="btn btn-outline-primary btn-sm"
                                   aria-label="Edit {{ $user->name }}">Edit</a>
                                <a href="{{ url('/users/delete/'.$user->id) }}" class="btn btn-outline-danger btn-sm"
                                   aria-label="Delete {{ $user->name }}" data-name="{{ $user->name }}"
                                   onclick="return confirm('Delete ' + this.dataset.name + '? This cannot be undone.')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function () {
    $('#usersTable').DataTable({
        initComplete: function () {
            $('#addUserBtn').appendTo('#usersTable_filter');
        },
        columnDefs: [{ targets: -1, orderable: false, searchable: false }],
        language: {
            search: 'Search users:',
            lengthMenu: 'Show _MENU_ users',
            info: 'Showing _START_ to _END_ of _TOTAL_ users',
            emptyTable: 'No users yet. Select "Add user" to create one.'
        }
    });
});
</script>
@endpush