<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $transactions = Transaction::query();
        $totalIncome = $transactions->clone()->where('type', 'income')->sum('amount');
        $totalExpenses = $transactions->clone()->where('type', 'expense')->sum('amount');

        return response()->json([
            'total_balance' => $totalIncome - $totalExpenses,
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpenses,
            'recent_transactions' => $transactions->orderByDesc('created_at')->orderByDesc('transaction_id')->limit(5)->get(),
        ]);
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Transaction::query()->orderByDesc('created_at')->orderByDesc('transaction_id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
        ]);

        $appUserId = AppUser::query()->latest('app_user_id')->value('app_user_id');

        if ($appUserId === null) {
            return response()->json([
                'message' => 'No app user available for transaction creation.',
            ], 422);
        }

        $transaction = Transaction::create([
            'app_user_id' => $appUserId,
            ...$validated,
        ]);

        return response()->json([
            'data' => $transaction,
        ], 201);
    }

    public function destroy(Transaction $transaction): JsonResponse
    {
        $transaction->delete();

        return response()->json([
            'message' => 'Transaction deleted successfully.',
        ]);
    }
}
