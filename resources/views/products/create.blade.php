@extends('layouts.app')

@section('content')

<div class="page-hd">
    <div>
        <h1>Add Product</h1>
        <p>Fill in the details and upload a product image</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline">&#8592; Back</a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h2>New Product</h2>
    </div>
    <div class="form-card-body">

        @if($errors->any())
        <div class="alert-errors">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('products.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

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

                {{-- Live preview --}}
                <div class="preview-box" id="preview-box">
                    <img id="preview-img" src="" alt="">
                    <div class="preview-info">
                        <div class="preview-name" id="preview-name"></div>
                        <div class="preview-size" id="preview-size"></div>
                    </div>
                </div>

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
                           value="{{ old('name') }}"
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
                                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                          placeholder="Describe the product...">{{ old('description') }}</textarea>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid-3">
                <div class="field">
                    <label>Price ($) <span class="required">*</span></label>
                    <input type="number" name="price" step="0.01"
                           value="{{ old('price') }}"
                           class="{{ $errors->has('price') ? 'err' : '' }}"
                           placeholder="29.99" min="0">
                    @error('price')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label>Stock Qty <span class="required">*</span></label>
                    <input type="number" name="stock"
                           value="{{ old('stock', 0) }}"
                           class="{{ $errors->has('stock') ? 'err' : '' }}"
                           placeholder="100" min="0">
                    @error('stock')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label>Status <span class="required">*</span></label>
                    <div class="toggle-row">
                        <label class="toggle-opt">
                            <input type="radio" name="status" value="active"
                                   {{ old('status','active') == 'active' ? 'checked' : '' }}>
                            ✓ Active
                        </label>
                        <label class="toggle-opt">
                            <input type="radio" name="status" value="inactive"
                                   {{ old('status') == 'inactive' ? 'checked' : '' }}>
                            ✗ Inactive
                        </label>
                    </div>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary"
                    style="width:100%; justify-content:center; height:44px; margin-top:8px; font-size:14px;">
                Save Product
            </button>
        </form>
    </div>
</div>
@endsection