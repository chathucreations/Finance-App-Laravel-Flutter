@extends('layouts.app')

@section('title', 'Edit Transaction')

@section('content')
<h3>Edit Transaction</h3>
<form action="{{ route('transactions.update', $transaction) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Type</label>
        <select name="type" id="type" class="form-select" required>
            <option value="income" {{ $transaction->type === 'income' ? 'selected' : '' }}>Income</option>
            <option value="expense" {{ $transaction->type === 'expense' ? 'selected' : '' }}>Expense</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" id="category_id" class="form-select" required>
            @foreach($incomeCategories as $cat)
                <option value="{{ $cat->id }}"
                        data-type="income"
                        {{ $transaction->category_id == $cat->id ? 'selected' : '' }}>
                    [Income] {{ $cat->name }}
                </option>
            @endforeach
            @foreach($expenseCategories as $cat)
                <option value="{{ $cat->id }}"
                        data-type="expense"
                        {{ $transaction->category_id == $cat->id ? 'selected' : '' }}>
                    [Expense] {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Amount</label>
        <input type="number"
               name="amount"
               value="{{ old('amount', $transaction->amount) }}"
               step="0.01"
               min="0"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Note</label>
        <input type="text"
               name="note"
               value="{{ old('note', $transaction->note) }}"
               class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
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
