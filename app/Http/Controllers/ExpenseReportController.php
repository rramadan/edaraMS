<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ExpenseCategory;
use App\Models\Branch;

class ExpenseReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('category', 'branch')
            ->orderBy('expense_date', 'desc');

        if ($request->filled('from_date')) {
            $query->where('expense_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->where('expense_date', '<=', $request->to_date);
        }

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

$expenses = $query->paginate(20);
        $totalExpenses = Expense::currentMonth()->sum('amount');

        $categories = ExpenseCategory::all();
        $branches = Branch::all();

        return view('expenses.reports.index', compact('expenses', 'totalExpenses', 'categories', 'branches'));
    }

    public function categoryReport(Request $request)
    {
        $data = Expense::select('expense_category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('expense_category_id')
            ->with('category')
            ->get();

        return view('expenses.reports.category', compact('data'));
    }

    public function dailyReport(Request $request)
    {
        $data = Expense::select('expense_date', DB::raw('SUM(amount) as total'))
            ->groupBy('expense_date')
            ->orderBy('expense_date', 'desc')
            ->limit(30)
            ->get();

        return view('expenses.reports.daily', compact('data'));
    }

    public function branchReport(Request $request)
    {
        $data = Expense::select('branch_id', DB::raw('SUM(amount) as total'))
            ->groupBy('branch_id')
            ->with('branch')
            ->get();

        return view('expenses.reports.branch', compact('data'));
    }

    public function exportPdf(Request $request)
    {
        $expenses = Expense::with('category', 'branch')->get();
        $pdf = Pdf::loadView('expenses.reports.pdf', compact('expenses'));
        return $pdf->download('expenses-report.pdf');
    }
}
