@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4 class="mb-3">
        {{ isset($product) ? 'Edit Product' : 'Add Product' }}
    </h4>

    <form method="POST"
          action="{{ isset($product)
                ? route('admin.products.update', $product->id)
                : route('admin.products.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($product) @method('PUT') @endisset

        <div class="row">

            <!-- Name -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $product->name ?? '') }}" required>
            </div>

            <!-- Product Service Type -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Service</label>
                <select name="product_service_id" class="form-control" required>
                    <option value="">-- Select Product Service --</option>

                    @foreach($services as $service)
                        <option value="{{ $service->id }}"
                            {{ old('product_service_id', $product->product_service_id ?? '') == $service->id ? 'selected' : '' }}>
                            {{ $service->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Short Description -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Short Description</label>
                <textarea id="short_description" name="short_description" rows="4"
                          class="form-control">{{ old('description', $product->short_description ?? '') }}</textarea>
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
            </div>

            <!-- Price -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control"
                       value="{{ old('price', $product->price ?? '') }}">
            </div>

            <!-- Discount -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Discount</label>
                <input type="number" name="discount" class="form-control"
                       value="{{ old('discount', $product->discount ?? 0) }}">
            </div>

            <!-- Quantity -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control"
                       value="{{ old('quantity', $product->quantity ?? 0) }}">
            </div>

            @php
                $images = isset($product) ? $product->images->values() : collect();
            @endphp

            <!-- IMAGE ONE -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Image One</label>
                <input type="file" name="image_one" class="form-control">

                @if(isset($images[0]))
                    <img src="{{ asset('storage/' . $images[0]->image) }}"
                        class="img-thumbnail mt-2"
                        style="height:120px; width:120px; object-fit:cover;">
                @endif
            </div>

            <!-- IMAGE TWO -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Image Two</label>
                <input type="file" name="image_two" class="form-control">

                @if(isset($images[1]))
                    <img src="{{ asset('storage/' . $images[1]->image) }}"
                        class="img-thumbnail mt-2"
                        style="height:120px; width:120px; object-fit:cover;">
                @endif
            </div>

            <!-- IMAGE THREE -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Image Three</label>
                <input type="file" name="image_three" class="form-control">

                @if(isset($images[2]))
                    <img src="{{ asset('storage/' . $images[2]->image) }}"
                        class="img-thumbnail mt-2"
                        style="height:120px; width:120px; object-fit:cover;">
                @endif
            </div>

            <!-- IMAGE FOUR -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Image Four</label>
                <input type="file" name="image_four" class="form-control">

                @if(isset($images[3]))
                    <img src="{{ asset('storage/' . $images[3]->image) }}"
                        class="img-thumbnail mt-2"
                        style="height:120px; width:120px; object-fit:cover;">
                @endif
            </div>


            <!-- Status -->
            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="form-label me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $product->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>

        </div>

        <button class="btn btn-primary">
            {{ isset($product) ? 'Update' : 'Create' }}
        </button>

    </form>
</div>
@endsection
