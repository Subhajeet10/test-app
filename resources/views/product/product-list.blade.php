@extends('layouts.app')

@section('title', 'Products List')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="panel">
        <a href="{{ url('admin/products/products-add') }}" class="btn btn-primary" id="addBtn">Add product</a>

        <div class="table-responsive">
            <table class="table table-hover w-100" id="productsTable">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Model</th>
                        <th>Selling price</th>
                        <th>Actual price</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->product_id }}</td>
                        <td>{{ $product->product_model }}</td>
                        <td>{{ $product->product_price }}</td>
                        <td>{{ $product->product_actual_price }}</td>
                        <td>{{ $product->product_description }}</td>
                        <td>
    @if($product->status === 'active')
        <span class="badge rounded-pill text-bg-success px-3 py-2">● Active</span>
    @else
        <span class="badge rounded-pill text-bg-danger px-3 py-2">● Deactive</span>
    @endif
</td>
                        <td>
                            <div class="actions">
                                <a href="{{ url('admin/products/products-edit/'.$product->Id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <form action="{{ url('products/delete/'.$product->Id) }}" method="POST"
                                      onsubmit="return confirm('Delete this product?')">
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
    $('#productsTable').DataTable({
        columnDefs: [{ targets: -1, orderable: false, searchable: false }],
        initComplete: function () {
            $('#addBtn').appendTo('#productsTable_filter');
        }
    });
});
</script>
@endpush