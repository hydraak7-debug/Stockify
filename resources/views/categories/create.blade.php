
@extends('layouts.app')

@section('title', 'Add Category - Stockify')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <h3 class="mb-4">Add New Category</h3>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}" required>

                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="3">{{ old('description') }}</textarea>

                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Save Category</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
        </form>

    </div>
</div>

@endsection
