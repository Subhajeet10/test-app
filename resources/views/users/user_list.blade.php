<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>

@include('common.leftnav')
@include('common.header', ['title' => 'User management'])

<main class="content">

    <div class="panel">
        <a href="{{ url('/users/add') }}" class="btn btn-primary" id="addUserBtn">Add user</a>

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
                                <a href="{{ url('/users/edit/'.$user->id) }}" class="btn btn-outline-primary btn-sm"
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
</main>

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
</body>
</html>