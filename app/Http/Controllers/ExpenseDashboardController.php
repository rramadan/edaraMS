<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseDashboardController extends Controller
{
    public function index()
    {
        $todayExpenses = Expense::whereDate('expense_date', today())->sum('amount');
        $monthExpenses = Expense::whereMonth('expense_date', now()->month)->sum('amount');
        $topCategory = Expense::select('expense_category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('expense_category_id')
            ->orderBy('total', 'desc')
            ->with('category')
            ->first();

        $chartData = Expense::select(
                DB::raw('DATE(expense_date) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->whereMonth('expense_date', now()->month)
            ->groupBy('date')
            ->pluck('total', 'date')
            ->toArray();

        return view('expenses.dashboard', compact('todayExpenses', 'monthExpenses', 'topCategory', 'chartData'));
    }
}

