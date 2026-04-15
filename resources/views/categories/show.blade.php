@extends('layouts.app')

@section('title', 'Category Products')

@section('content')
    <style>
        .category-detail-header {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            padding: 32px 28px;
            border-radius: 20px;
            margin-bottom: 30px;
            color: white;
        }
        .category-detail-header h1 {
            margin: 0 0 12px 0;
            font-size: 2.2rem;
            color: white;
        }
        .category-detail-header p {
            margin: 0;
            opacity: 0.9;
            max-width: 600px;
            line-height: 1.6;
        }
        .category-toolbar {
            display: flex;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }
        .category-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .category-stat-card {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(8, 145, 178, 0.08));
            border: 2px solid rgba(6, 182, 212, 0.3);
            border-radius: 16px;
            padding: 24px;
        }
        .category-stat-number {
            display: block;
            font-size: 2.5rem;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 8px;
        }
        .category-stat-label {
            display: block;
            color: #a5f3fc;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .category-products-table-container {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.15), rgba(8, 145, 178, 0.15));
            border-radius: 20px;
            padding: 28px;
            border: 2px solid rgba(6, 182, 212, 0.3);
        }
        .category-products-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(15, 23, 42, 0.95);
            border-radius: 12px;
            overflow: hidden;
        }
        .category-products-table thead {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }
        .category-products-table th {
            padding: 16px 20px;
            text-align: left;
            color: white;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .category-products-table tbody tr {
            border-bottom: 1px solid rgba(6, 182, 212, 0.2);
            transition: background 0.2s ease;
        }
        .category-products-table tbody tr:hover {
            background: rgba(6, 182, 212, 0.1);
        }
        .category-products-table td {
            padding: 16px 20px;
            color: #e2e8f0;
        }
        .product-name {
            font-weight: 600;
            color: #f8fafc;
        }
        .product-price {
            color: #34d399;
            font-weight: 600;
        }
        .product-actions {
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
        .empty-category-products {
            text-align: center;
            padding: 60px 40px;
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(8, 145, 178, 0.1));
            border-radius: 20px;
            border: 2px dashed rgba(6, 182, 212, 0.3);
            color: var(--muted);
        }
    </style>

    <div class="category-detail-header">
        <h1>{{ $category->name }}</h1>
        <p>Showing all products assigned to this category. Use the buttons to edit items or return to the category list.</p>
        <div class="category-toolbar">
            <a href="/categories" class="button secondary">Back to Categories</a>
            <a href="/products/create" class="button primary">Add Product</a>
        </div>
    </div>

    <div class="category-stats">
        <div class="category-stat-card">
            <span class="category-stat-number">{{ $category->products->count() }}</span>
            <span class="category-stat-label">Total Products</span>
        </div>
        <div class="category-stat-card">
            <span class="category-stat-number">${{ number_format($category->products->sum('price'), 2) }}</span>
            <span class="category-stat-label">Price Sum</span>
        </div>
        <div class="category-stat-card">
            <span class="category-stat-number">{{ $category->products->sum('stock') }}</span>
            <span class="category-stat-label">Total Inventory</span>
        </div>
    </div>

    @if($category->products->count())
        <div class="category-products-table-container">
            <table class="category-products-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category->products as $product)
                        <tr>
                            <td class="product-name">{{ $product->name }}</td>
                            <td>{{ $product->description ?: 'No description' }}</td>
                            <td class="product-price">${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock }} pcs</td>
                            <td style="text-align:right;">
                                <div class="product-actions">
                                    <a href="/products/{{ $product->id }}" class="action-btn" style="background: linear-gradient(135deg, #06b6d4, #0891b2); color: white;" title="View Details">View</a>
                                    <a href="/products/{{ $product->id }}/edit" class="action-btn action-edit" title="Edit Product">Edit</a>
                                    <form action="/products/{{ $product->id }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Delete Product" onclick="return confirm('Delete this product?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-category-products">
            <p>This category does not have any products yet. <a href="/products/create" style="color: #06b6d4; font-weight: 600;">Add a product now.</a></p>
        </div>
    @endif
@endsection
