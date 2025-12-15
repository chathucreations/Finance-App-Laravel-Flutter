@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<h3>Edit Category</h3>
<form action="{{ route('categories.update', $category) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-select" required>
            <option value="income" {{ $category->type === 'income' ? 'selected' : '' }}>Income</option>
            <option value="expense" {{ $category->type === 'expense' ? 'selected' : '' }}>Expense</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Category Name</label>
        <input type="text"
               name="name"
               value="{{ old('name', $category->name) }}"
               class="form-control" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
