<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $incomeCategories = Category::where('type', 'income')->orderBy('name')->get();
        $expenseCategories = Category::where('type', 'expense')->orderBy('name')->get();

        return view('transactions.create', compact('incomeCategories', 'expenseCategories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => ['required', 'in:income,expense'],
            'category_id' => ['required', 'exists:categories,id'],
            'amount'      => ['required', 'numeric', 'min:0'],
            'note'        => ['nullable', 'string', 'max:255'],
        ]);

        $category = Category::findOrFail($data['category_id']);
        if ($category->type !== $data['type']) {
            return back()->withErrors(['category_id' => 'Category type mismatch.'])->withInput();
        }

        $data['user_id'] = Auth::id();

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('success', 'Transaction added.');
    }

    public function edit(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $incomeCategories = Category::where('type', 'income')->orderBy('name')->get();
        $expenseCategories = Category::where('type', 'expense')->orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'incomeCategories', 'expenseCategories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $data = $request->validate([
            'type'        => ['required', 'in:income,expense'],
            'category_id' => ['required', 'exists:categories,id'],
            'amount'      => ['required', 'numeric', 'min:0'],
            'note'        => ['nullable', 'string', 'max:255'],
        ]);

        $category = Category::findOrFail($data['category_id']);
        if ($category->type !== $data['type']) {
            return back()->withErrors(['category_id' => 'Category type mismatch.'])->withInput();
        }

        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success', 'Transaction updated.');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted.');
    }

    protected function authorizeTransaction(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
