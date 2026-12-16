
@extends('layouts.app')

@section('title', 'Stock In History - Stockify')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Stock In History</h2>

    <a href="{{ route('stock-ins.create') }}" class="btn btn-success">
        Add Stock In
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Product</th>
                    <th>Quantity Added</th>
                    <th>Notes</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($stockIns as $stockIn)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $stockIn->product->name }}</td>
                        <td>
                            <span class="badge bg-success">
                                +{{ $stockIn->quantity }}
                            </span>
                        </td>
                        <td>{{ $stockIn->notes ?? '-' }}</td>
                        <td>{{ $stockIn->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            No stock in records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
