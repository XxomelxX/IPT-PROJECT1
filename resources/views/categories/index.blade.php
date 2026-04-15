@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <style>
        .categories-header {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            padding: 28px 24px;
            border-radius: 20px;
            margin-bottom: 24px;
            color: white;
        }
        .categories-header h1 {
            margin: 0 0 8px 0;
            font-size: 2rem;
            color: white;
        }
        .categories-header p {
            margin: 0;
            opacity: 0.95;
            font-size: 0.95rem;
        }
        .categories-toolbar {
            display: flex;
            gap: 12px;
            margin-top: 16px;
            flex-wrap: wrap;
        }
        .categories-table-container {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.15), rgba(8, 145, 178, 0.15));
            border-radius: 20px;
            padding: 28px;
            border: 2px solid rgba(6, 182, 212, 0.3);
        }
        .categories-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(15, 23, 42, 0.95);
            border-radius: 12px;
            overflow: hidden;
        }
        .categories-table thead {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }
        .categories-table th {
            padding: 16px 20px;
            text-align: left;
            color: white;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .categories-table tbody tr {
            border-bottom: 1px solid rgba(6, 182, 212, 0.2);
            transition: background 0.2s ease;
        }
        .categories-table tbody tr:hover {
            background: rgba(6, 182, 212, 0.1);
        }
        .categories-table td {
            padding: 16px 20px;
            color: #e2e8f0;
        }
        .category-name {
            font-weight: 600;
            color: #f8fafc;
        }
        .category-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }
        .action-btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .action-view {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            color: white;
        }
        .action-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(6, 182, 212, 0.3);
        }
        .action-edit {
            background: rgba(148, 163, 184, 0.2);
            color: #cbd5e1;
            border: 1px solid rgba(148, 163, 184, 0.3);
        }
        .action-edit:hover {
            background: rgba(148, 163, 184, 0.3);
            transform: translateY(-2px);
        }
        .action-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        .action-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(239, 68, 68, 0.3);
        }
        .empty-categories {
            text-align: center;
            padding: 60px 40px;
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(8, 145, 178, 0.1));
            border-radius: 20px;
            border: 2px dashed rgba(6, 182, 212, 0.3);
            color: var(--muted);
        }
    </style>

    <div class="categories-header">
        <h1>Categories</h1>
        <div class="categories-toolbar">
            <a href="/categories/create" class="button primary">+ Add Category</a>
            <a href="/products" class="button secondary">View Products</a>
        </div>
    </div>

    @if($categories->count())
        <div class="categories-table-container">
            <table class="categories-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td class="category-name">{{ $category->name }}</td>
                            <td>{{ $category->description ?: 'No description added' }}</td>
                            <td>{{ $category->products_count }} product{{ $category->products_count === 1 ? '' : 's' }}</td>
                            <td style="text-align:right;">
                                <div class="category-actions">
                                    <a href="/categories/{{ $category->id }}" class="action-btn action-view" title="View Products">View</a>
                                    <a href="/categories/{{ $category->id }}/edit" class="action-btn action-edit" title="Edit Category">Edit</a>
                                    <form action="/categories/{{ $category->id }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Delete Category" onclick="return confirm('Delete this category?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-categories">
            <p>No categories found yet. <a href="/categories/create" style="color: #06b6d4; font-weight: 600;">Click here to add your first category.</a></p>
        </div>
    @endif
@endsection
