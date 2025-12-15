@extends('layouts.app')

@section('title', 'Add Category')

@section('content')
<h3>Add Category</h3>
<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-select" required>
            <option value="">-- Select --</option>
            <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Income</option>
            <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Expense</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Category Name</label>
        <input type="text"
               name="name"
               value="{{ old('name') }}"
               class="form-control" required>
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
