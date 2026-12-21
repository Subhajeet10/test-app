@extends('layouts.app')

@section('title', 'Edit product')

@section('content')
    <div class="panel form-panel">
        <form action="{{ url('/admin/products/products-edit/'.$product->Id) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label for="product_model" class="form-label">Product model</label>
                    <input type="text" id="product_model" name="product_model"
                           value="{{ old('product_model', $product->product_model) }}"
                           class="form-control @error('product_model') is-invalid @enderror" required>
                    @error('product_model') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="product_price" class="form-label">Selling price</label>
                    <input type="number" id="product_price" name="product_price" step="0.01" min="0"
                           value="{{ old('product_price', $product->product_price) }}"
                           class="form-control @error('product_price') is-invalid @enderror" required>
                    @error('product_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="product_actual_price" class="form-label">Actual price</label>
                    <input type="number" id="product_actual_price" name="product_actual_price" step="0.01" min="0"
                           value="{{ old('product_actual_price', $product->product_actual_price) }}"
                           class="form-control @error('product_actual_price') is-invalid @enderror" required>
                    @error('product_actual_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="product_description" class="form-label">Description</label>
                    <input type="text" id="product_description" name="product_description"
                           value="{{ old('product_description', $product->product_description) }}"
                           class="form-control @error('product_description') is-invalid @enderror" required>
                    @error('product_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="product_description2" class="form-label">Additional description</label>
                    <input type="text" id="product_description2" name="product_description2"
                           value="{{ old('product_description2', $product->product_description2) }}"
                           class="form-control @error('product_description2') is-invalid @enderror" required>
                    @error('product_description2') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status"
                            class="form-select @error('status') is-invalid @enderror" required>
                        @foreach(['active' => 'Active', 'deactive' => 'Deactive'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $product->status) == $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="product_feature" class="form-label">Features (one per line)</label>
                    <textarea id="product_feature" name="product_feature" rows="4"
                              class="form-control @error('product_feature') is-invalid @enderror"
                              required>{{ old('product_feature', implode("\n", (array) $product->product_feature)) }}</textarea>
                    @error('product_feature') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="{{ url('/admin/products/products-list') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection