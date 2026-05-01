@extends('layouts.app')

@section('content')

<div class="page-hd">
    <div>
        <h1>Edit Product</h1>
        <p>Update product details and image</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline">&#8592; Back</a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h2>Edit Product</h2>
    </div>
    <div class="form-card-body">

        @if($errors->any())
        <div class="alert-errors">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- IMAGE UPLOAD --}}
            <div class="section-sep">Product Image</div>

            <div class="field">
                <div class="upload-zone">
                    <input type="file" name="image" accept="image/*">
                    <div class="upload-icon">🖼️</div>
                    <p class="upload-text">
                        <strong>Click to upload</strong> or drag & drop
                    </p>
                    <p class="upload-hint">JPG, PNG, WEBP — Max 2MB</p>
                </div>

                {{-- Current image preview --}}
                @if($product->image)
                    <div class="preview-box" id="preview-box">
                        <img id="preview-img" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        <div class="preview-info">
                            <div class="preview-name">Current image</div>
                            <div class="preview-size">Leave empty to keep current image</div>
                        </div>
                    </div>
                @endif

                @error('image')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- PRODUCT INFO --}}
            <div class="section-sep">Product Details</div>

            <div class="grid-2">
                <div class="field">
                    <label>Product Name <span class="required">*</span></label>
                    <input type="text" name="name"
                           value="{{ old('name', $product->name) }}"
                           class="{{ $errors->has('name') ? 'err' : '' }}"
                           placeholder="e.g. Wireless Headphones">
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label>Category <span class="required">*</span></label>
                    <select name="category_id"
                            class="{{ $errors->has('category_id') ? 'err' : '' }}">
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                    {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="field">
                <label>Description</label>
                <textarea name="description"
                          class="{{ $errors->has('description') ? 'err' : '' }}"
                          placeholder="Describe the product...">{{ old('description', $product->description) }}</textarea>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid-3">
                <div class="field">
                    <label>Price ($) <span class="required">*</span></label>
                    <input type="number" name="price" step="0.01"
                           value="{{ old('price', $product->price) }}"
                           class="{{ $errors->has('price') ? 'err' : '' }}"
                           placeholder="29.99" min="0">
                    @error('price')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label>Stock Qty <span class="required">*</span></label>
                    <input type="number" name="stock"
                           value="{{ old('stock', $product->stock) }}"
                           class="{{ $errors->has('stock') ? 'err' : '' }}"
                           placeholder="100" min="0">
                    @error('stock')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label>Status <span class="required">*</span></label>
                    <div class="toggle-row">
                        <label class="toggle-opt">
                            <input type="radio" name="status" value="active"
                                   {{ old('status', $product->status) == 'active' ? 'checked' : '' }}>
                            ✓ Active
                        </label>
                        <label class="toggle-opt">
                            <input type="radio" name="status" value="inactive"
                                   {{ old('status', $product->status) == 'inactive' ? 'checked' : '' }}>
                            ✗ Inactive
                        </label>
                    </div>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary"
                    style="width:100%; justify-content:center; height:44px; margin-top:8px; font-size:14px;">
                Update Product
            </button>
        </form>
    </div>
</div>
@endsection
