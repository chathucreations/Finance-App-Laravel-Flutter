<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $income = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->sum('amount');

        $transactions = Transaction::with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact('income', 'expense', 'transactions'));
    }
}
