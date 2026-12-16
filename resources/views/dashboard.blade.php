
@extends('layouts.app')

@section('title', 'Dashboard - Stockify')

@section('content')

<h2 class="mb-1">Dashboard</h2>
<p class="text-muted mb-4">Inventory Management Overview</p>

<div class="row g-4">

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Products</h6>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Categories</h6>
                <h2>{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Stock</h6>
                <h2>{{ $totalStock }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Stock In</h6>
                <h2>{{ $totalStockIn }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Stock Out</h6>
                <h2>{{ $totalStockOut }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Low Stock (5 or less)</h6>
                <h2 class="text-danger">{{ $lowStock }}</h2>
            </div>
        </div>
    </div>

</div>

@endsection
