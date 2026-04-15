@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #1e1eb165, #b7f00d);
            padding: 32px 28px;
            border-radius: 20px;
            margin-bottom: 32px;
            color: white;
        }
        .dashboard-header h1 {
            margin: 0 0 12px 0;
            font-size: 2.2rem;
            color: white;
        }
        .dashboard-header p {
            margin: 0;
            opacity: 0.9;
            max-width: 600px;
            line-height: 1.6;
            font-size: 1rem;
        }
        .dashboard-toolbar {
            display: flex;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(18, 17, 13, 0.1), rgba(8, 145, 178, 0.08));
            border: 2px solid rgba(24, 176, 16, 0.3);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(10px);
        }
        .stat-card-number {
            display: block;
            font-size: 2.5rem;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 8px;
        }
        .stat-card-label {
            display: block;
            color: #a5f3fc;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
    </style>

    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <div class="dashboard-toolbar">
            <a href="/categories" class="button secondary">Manage Categories</a>
            <a href="/products" class="button primary">Manage Products</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-card-number">{{ \App\Models\Category::count() }}</span>
            <span class="stat-card-label">Total Categories</span>
        </div>
        <div class="stat-card">
            <span class="stat-card-number">{{ \App\Models\Product::count() }}</span>
            <span class="stat-card-label">Total Products</span>
        </div>
        <div class="stat-card">
            <span class="stat-card-number">{{ \App\Models\Product::count() ? number_format(\App\Models\Product::sum('stock')) : 0 }}</span>
            <span class="stat-card-label">Total Inventory</span>
        </div>
    </div>
@endsection
