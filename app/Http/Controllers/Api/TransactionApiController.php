<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionApiController extends Controller
{
    // GET /api/transactions?type=income|expense&category_id=&page=
    public function index(Request $request)
    {
        $query = Transaction::with('category')
            ->where('user_id', Auth::id());

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $transactions = $query->latest()->paginate(10);

        return response()->json($transactions);
    }

    // POST /api/transactions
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
            return response()->json([
                'message' => 'Category type mismatch.',
            ], 422);
        }

        $data['user_id'] = Auth::id();

        $transaction = Transaction::create($data)->load('category');

        return response()->json($transaction, 201);
    }

    // GET /api/transactions/{transaction}
    public function show(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $transaction->load('category');

        return response()->json($transaction);
    }

    // PUT /api/transactions/{transaction}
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
            return response()->json([
                'message' => 'Category type mismatch.',
            ], 422);
        }

        $transaction->update($data);

        return response()->json($transaction->fresh()->load('category'));
    }

    // DELETE /api/transactions/{transaction}
    public function destroy(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $transaction->delete();

        return response()->json([
            'message' => 'Transaction deleted',
        ]);
    }

    protected function authorizeTransaction(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Forbidden');
        }
    }
}
