@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Total Income</h5>
                <h3 class="text-success">{{ number_format($income, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Total Expense</h5>
                <h3 class="text-danger">{{ number_format($expense, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Balance</h5>
                <h3>{{ number_format($income - $expense, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<h4>Recent Transactions</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Note</th>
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
            </tr>
        @empty
            <tr>
                <td colspan="5">No transactions yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
