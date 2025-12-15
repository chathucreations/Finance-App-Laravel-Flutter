@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Transactions</h3>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">Add Transaction</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Note</th>
            <th width="160">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $t)
            <tr>
                <td>{{ $t->created_at->format('Y-m-d') }}</td>
                <td>{{ ucfirst($t->type) }}</td>
                <td>{{ $t->category->name ?? '-' }}</td>
                <td>{{ number_format($t->amount, 2) }}</td>
                <td>{{ $t->note }}</td>
                <td>
                    <a href="{{ route('transactions.edit', $t) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('transactions.destroy', $t) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this transaction?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No transactions.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $transactions->links() }}
@endsection
