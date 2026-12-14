@extends('layouts.app')

@section('title', 'Customer List')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="panel">
        <a href="{{ url('/customers/customers-add') }}" class="btn btn-primary" id="addBtn">Add customer</a>

        <div class="table-responsive">
            <table class="table table-hover w-100" id="customersTable">
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td>{{ $customer->customer_id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->status }}</td>
                        <td>{{ $customer->address }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ url('/customers/customers-edit/'.$customer->Id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <form action="{{ url('/customers/delete/'.$customer->Id) }}" method="POST"
                                      onsubmit="return confirm('Delete this customer?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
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
    $('#customersTable').DataTable({
        columnDefs: [{ targets: -1, orderable: false, searchable: false }],
        initComplete: function () {
            $('#addBtn').appendTo('#customersTable_filter');
        }
    });
});
</script>
@endpush