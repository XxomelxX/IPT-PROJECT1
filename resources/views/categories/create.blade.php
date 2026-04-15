@extends('layouts.app')

@section('title', 'Add Category')

@section('content')
    <div class="page-header">
        <div>
            <h1>Add Category</h1>
        <div class="toolbar">
            <a href="/categories" class="button secondary">Back to Categories</a>
        </div>
    </div>

    <div class="form-panel">
        <form action="/categories" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" id="name" name="name" autocomplete="off" required value="{{ old('name') }}">
                <span class="field-note">Example: Shoes, Bags, Makeup, Toys.</span>
                @error('name') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
                <span class="field-note">Optional. Add a short note so the category is easy to recognize.</span>
                @error('description') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="toolbar" style="justify-content:flex-start; margin-top: 10px;">
                <button type="submit" class="button primary">Save Category</button>
                <a href="/categories" class="button secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
