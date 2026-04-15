@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Category</h1>
            <p>Change the category name or description and save. The form is kept simple so there is no confusion.</p>
        </div>
        <div class="toolbar">
            <a href="/categories" class="button secondary">Back to Categories</a>
        </div>
    </div>

    <div class="form-panel">
        <form action="/categories/{{ $category->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" id="name" name="name" autocomplete="off" required value="{{ old('name', $category->name) }}">
                @error('name') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $category->description) }}</textarea>
                <span class="field-note">Optional. Keep it short so the category is easy to identify.</span>
                @error('description') <span class="field-note" style="color: #fb7185;">{{ $message }}</span> @enderror
            </div>

            <div class="toolbar" style="justify-content:flex-start; margin-top: 10px;">
                <button type="submit" class="button primary">Update Category</button>
                <a href="/categories" class="button secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
