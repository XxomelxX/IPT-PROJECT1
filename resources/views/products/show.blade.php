@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <style>
        .product-detail-header {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            padding: 32px 28px;
            border-radius: 20px;
            margin-bottom: 30px;
            color: white;
        }
        .product-detail-header h1 {
            margin: 0 0 12px 0;
            font-size: 2.2rem;
            color: white;
        }
        .product-detail-header p {
            margin: 0;
            opacity: 0.9;
            max-width: 600px;
            line-height: 1.6;
        }
        .detail-toolbar {
            display: flex;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .detail-card {
            background: rgba(6, 182, 212, 0.1);
            border: 2px solid rgba(6, 182, 212, 0.3);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(10px);
        }
        .detail-card h3 {
            margin: 0 0 8px 0;
            color: #a5f3fc;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .detail-value {
            margin: 0;
            color: #f8fafc;
            font-size: 1.6rem;
            font-weight: 700;
        }
        .category-badge {
            display: inline-block;
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            color: white;
            padding: 12px 18px;
            border-radius: 999px;
            font-weight: 600;
            margin-top: 8px;
        }
        .description-panel {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(6, 182, 212, 0.2);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 24px;
        }
        .description-panel h2 {
            margin: 0 0 16px 0;
            color: #a5f3fc;
            font-size: 1.1rem;
        }
        .description-text {
            color: #cbd5e1;
            line-height: 1.8;
            margin: 0;
        }
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-box {
            background: rgba(6, 182, 212, 0.08);
            padding: 18px;
            border-radius: 12px;
            border-left: 4px solid #06b6d4;
        }
        .stat-label {
            color: #94a3b8;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        .stat-value {
            color: #f8fafc;
            font-size: 1.8rem;
            font-weight: 700;
        }
    </style>

    <div class="product-detail-header">
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description ?: 'No description provided for this product.' }}</p>
        <div class="detail-toolbar">
            <a href="/products" class="button secondary">← Back to Products</a>
            <a href="/products/{{ $product->id }}/edit" class="button primary">Edit Product</a>
            <form action="/products/{{ $product->id }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="button danger" onclick="return confirm('Delete this product permanently?')">Delete</button>
            </form>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-box">
            <div class="stat-label">Category</div>
            <span class="category-badge">{{ $product->category ? $product->category->name : 'Category Deleted' }}</span>
        </div>
        <div class="stat-box">
            <div class="stat-label">Price</div>
            <div class="stat-value" style="color: #34d399;">${{ number_format($product->price, 2) }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">In Stock</div>
            <div class="stat-value" style="color: #60a5fa;">{{ $product->stock }} pcs</div>
        </div>
    </div>

    <div class="description-panel">
        <h2>Product Details</h2>
        <table style="width: 100%; color: #cbd5e1;">
            <tr style="border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                <td style="padding: 12px 0; font-weight: 600; color: #a5f3fc;">Product ID</td>
                <td style="padding: 12px 0; text-align: right;">{{ $product->id }}</td>
            </tr>
            <tr style="border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                <td style="padding: 12px 0; font-weight: 600; color: #a5f3fc;">Category</td>
                <td style="padding: 12px 0; text-align: right;">{{ $product->category ? $product->category->name : 'Category Deleted' }}</td>
            </tr>
            <tr style="border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                <td style="padding: 12px 0; font-weight: 600; color: #a5f3fc;">Price</td>
                <td style="padding: 12px 0; text-align: right; color: #34d399; font-weight: 600;">${{ number_format($product->price, 2) }}</td>
            </tr>
            <tr style="border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                <td style="padding: 12px 0; font-weight: 600; color: #a5f3fc;">Quantity In Stock</td>
                <td style="padding: 12px 0; text-align: right; color: #60a5fa; font-weight: 600;">{{ $product->stock }} pieces</td>
            </tr>
            <tr style="border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                <td style="padding: 12px 0; font-weight: 600; color: #a5f3fc;">Created</td>
                <td style="padding: 12px 0; text-align: right;">{{ $product->created_at->format('M d, Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 0; font-weight: 600; color: #a5f3fc;">Last Updated</td>
                <td style="padding: 12px 0; text-align: right;">{{ $product->updated_at->format('M d, Y') }}</td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; padding: 24px; color: #94a3b8; font-size: 0.9rem;">
        Product management made simple and intuitive for everyone
    </div>
@endsection
