
@extends('layouts.app')

@section('title', 'Add Stock Out - Stockify')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <h3 class="mb-4">Add Stock Out</h3>

        <form action="{{ route('stock-outs.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Select Product</label>

                <select name="product_id" class="form-select" required>
                    <option value="">Select Product</option>

                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} (Available Stock: {{ $product->quantity }})
                        </option>
                    @endforeach
                </select>

                @error('product_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity to Remove</label>

                <input type="number" name="quantity" class="form-control"
                       value="{{ old('quantity') }}" min="1" required>

                @error('quantity')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>

                <textarea name="notes" class="form-control"
                          rows="3">{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-danger">Save Stock Out</button>

            <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection
