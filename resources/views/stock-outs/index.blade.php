
@extends('layouts.app')

@section('title', 'Stock Out History - Stockify')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Stock Out History</h2>

    <a href="{{ route('stock-outs.create') }}" class="btn btn-danger">
        Add Stock Out
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Product</th>
                    <th>Quantity Removed</th>
                    <th>Notes</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($stockOuts as $stockOut)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $stockOut->product->name }}</td>
                        <td>
                            <span class="badge bg-danger">
                                -{{ $stockOut->quantity }}
                            </span>
                        </td>
                        <td>{{ $stockOut->notes ?? '-' }}</td>
                        <td>{{ $stockOut->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            No stock out records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
