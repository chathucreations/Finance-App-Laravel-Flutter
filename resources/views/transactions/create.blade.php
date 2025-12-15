@extends('layouts.app')

@section('title', 'Add Transaction')

@section('content')
<h3>Add Transaction</h3>
<form action="{{ route('transactions.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Type</label>
        <select name="type" id="type" class="form-select" required>
            <option value="">-- Select --</option>
            <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Income</option>
            <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Expense</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">-- Select category --</option>
            @foreach($incomeCategories as $cat)
                <option value="{{ $cat->id }}" data-type="income"
                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                    [Income] {{ $cat->name }}
                </option>
            @endforeach
            @foreach($expenseCategories as $cat)
                <option value="{{ $cat->id }}" data-type="expense"
                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                    [Expense] {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Amount</label>
        <input type="number"
               name="amount"
               value="{{ old('amount') }}"
               step="0.01"
               min="0"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Note</label>
        <input type="text"
               name="note"
               value="{{ old('note') }}"
               class="form-control">
    </div>

    <button class="btn btn-primary">Save</button>
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back</a>
</form>

<script>
    const typeSelect = document.getElementById('type');
    const categorySelect = document.getElementById('category_id');

    function filterCategories() {
        const selectedType = typeSelect.value;
        Array.from(categorySelect.options).forEach(option => {
            const type = option.getAttribute('data-type');
            if (!type) return;
            option.style.display = (selectedType === '' || type === selectedType) ? 'block' : 'none';
        });
    }

    typeSelect.addEventListener('change', filterCategories);
    filterCategories();
</script>
@endsection
