@extends('layouts.app')

@section('title', 'Edit customer')

@section('content')
    <div class="panel form-panel">
        <form action="{{ url('/customers/customers-edit/'.$customer->id) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label for="customer_name" class="form-label">Customer name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}"
                           class="form-control @error('name') is-invalid @enderror" disabled>
                    @error('name') <div class="invalid-feedback" >{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}"
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $customer->address) }}"
                           class="form-control @error('address') is-invalid @enderror" required>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                    <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
              <select id="status" name="status"
                    class="form-select @error('status') is-invalid @enderror" required>
                <option value="">Select status</option>
                @foreach(['active' => 'Active', 'deactive' => 'Deactive'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $customer->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
          
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="{{ url('/products/products-list') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection