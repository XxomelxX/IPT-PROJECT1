@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <style>
        .products-header {
            background: linear-gradient(135deg, #1c5e31, #0891b2);
            padding: 28px 24px;
            border-radius: 20px;
            margin-bottom: 24px;
            color: white;
        }
        .products-header h1 {
            margin: 0 0 8px 0;
            font-size: 2rem;
            color: white;
        }
        .products-header p {
            margin: 0;
            opacity: 0.95;
            font-size: 0.95rem;
        }
        .products-toolbar {
            display: flex;
            gap: 12px;
            margin-top: 16px;
            flex-wrap: wrap;
        }
        .products-table-container {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.15), rgba(8, 145, 178, 0.15));
            border-radius: 20px;
            padding: 28px;
            border: 2px solid rgba(6, 182, 212, 0.3);
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(15, 23, 42, 0.95);
            border-radius: 12px;
            overflow: hidden;
        }
        .products-table thead {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }
        .products-table th {
            padding: 16px 20px;
            text-align: left;
            color: white;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .products-table tbody tr {
            border-bottom: 1px solid rgba(6, 182, 212, 0.2);
            transition: background 0.2s ease;
        }
        .products-table tbody tr:hover {
            background: rgba(6, 182, 212, 0.1);
        }
        .products-table td {
            padding: 16px 20px;
            color: #e2e8f0;
        }
        .product-name {
            font-weight: 600;
            color: #f8fafc;
        }
        .product-category {
            display: inline-block;
            background: rgba(6, 182, 212, 0.25);
            color: #a5f3fc;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(6, 182, 212, 0.4);
        }
        .product-price {
            color: #34d399;
            font-weight: 600;
            font-size: 1.05rem;
        }
        .product-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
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
        .empty-products {
            text-align: center;
            padding: 60px 40px;
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(8, 145, 178, 0.1));
            border-radius: 20px;
            border: 2px dashed rgba(6, 182, 212, 0.3);
            color: var(--muted);
        }
    </style>

    <div class="products-header">
        <h1>Products</h1>
        <div class="products-toolbar">
            <a href="/products/create" class="button primary">+ Add Product</a>
            <a href="/categories" class="button secondary">View Categories</a>
        </div>
    </div>

    @if($products->count())
        <div class="products-table-container">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td class="product-name">{{ $product->name }}</td>
                            <td><span class="product-category">{{ $product->category ? $product->category->name : 'Category Deleted' }}</span></td>
                            <td class="product-price">${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock }} pcs</td>
                            <td style="text-align:right;">
                                <div class="product-actions">
                                    <a href="/products/{{ $product->id }}" class="action-btn action-view" title="View Details">View</a>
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

            <div class="pagination">
                {{ $products->links() }}
            </div>
        </div>
    @else
        <div class="empty-products">
            <p>No products available yet. <a href="/products/create" style="color: #06b6d4; font-weight: 600;">Click here to add your first product.</a></p>
        </div>
    @endif
@endsection

