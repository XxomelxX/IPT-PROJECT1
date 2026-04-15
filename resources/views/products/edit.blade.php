@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Product</h1>
            <p>Update the product fields and save. The form stays clean and readable so nothing gets lost.</p>
        </div>
        <div class="toolbar">
            <a href="/products" class="button secondary">Back to Products</a>
        </div>
    </div>

    <div class="form-panel">
        <form action="/products/{{ $product->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" autocomplete="off" required value="{{ old('name', $product->name) }}">
                @error('name') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
                <span class="field-note">Optional. Provide a short description that matches the product.</span>
                @error('description') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" step="0.01" required value="{{ old('price', $product->price) }}">
                <span class="field-note">Price should be in numeric format only.</span>
                @error('price') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="stock">Quantity</label>
                <input type="number" id="stock" name="stock" required value="{{ old('stock', $product->stock) }}">
                <span class="field-note">Enter how many pieces are available.</span>
                @error('stock') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="toolbar" style="justify-content:flex-start; margin-top: 10px;">
                <button type="submit" class="button primary">Save Changes</button>
                <a href="/products" class="button secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
