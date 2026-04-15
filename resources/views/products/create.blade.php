@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <div class="page-header">
        <div>
            <h1>Add Product</h1>
            <p>Fill in the product details and select the category. The entire form is designed to be easy to follow.</p>
        </div>
        <div class="toolbar">
            <a href="/products" class="button secondary">Back to Products</a>
            <a href="/categories/create" class="button secondary">Add Category</a>
        </div>
    </div>

    <div class="form-panel">
        <form action="/products" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" autocomplete="off" required value="{{ old('name') }}">
                <span class="field-note">Example: "Running Shoes" or "Bluetooth Speaker"</span>
                @error('name') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
                <span class="field-note">Optional. Write a short note about the product.</span>
                @error('description') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <span class="field-note">Select the category that best fits this product.</span>
                @error('category_id') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" step="0.01" required value="{{ old('price') }}">
                <span class="field-note">Enter the value in your local currency.</span>
                @error('price') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="stock">Quantity</label>
                <input type="number" id="stock" name="stock" required value="{{ old('stock', 0) }}">
                <span class="field-note">How many items are available in stock?</span>
                @error('stock') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="toolbar" style="justify-content:flex-start; margin-top: 10px;">
                <button type="submit" class="button primary">Save Product</button>
                <a href="/products" class="button secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
