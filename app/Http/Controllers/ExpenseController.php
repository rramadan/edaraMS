<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Expense::with(['category', 'branch'])
            ->orderBy('expense_date', 'desc');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('beneficiary', 'like', '%' . $request->search . '%')
                  ->orWhereHas('category', function ($qc) use ($request) {
                      $qc->where('name_ar', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        $expenses = $query->paginate(20);

        $total = $expenses->sum('amount');

        return view('expenses.index', compact('expenses', 'total'));
    }

    public function create()
    {
        $categories = \App\Models\ExpenseCategory::active()->get();
        $branches = \App\Models\Branch::where('is_active', true)->get();

        return view('expenses.create', compact('categories', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'branch_id' => 'required|exists:branches,id',
            'payment_method' => 'required|in:cash,bank,vault',
            'beneficiary' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'attachment' => 'nullable|image|mimes:jpg,png,pdf|max:2048',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('expense-attachments', 'public');
        }

        \App\Models\Expense::create($data);

return redirect()->route('expenses.expenses.index')->with('success', 'تم تسجيل المصروف بنجاح');
    }

    public function show(\App\Models\Expense $expense)
    {
        $expense->load(['category', 'branch', 'creator']);

        return view('expenses.show', compact('expense'));
    }

    public function edit(\App\Models\Expense $expense)
    {
        $categories = \App\Models\ExpenseCategory::active()->get();
        $branches = \App\Models\Branch::where('is_active', true)->get();

        return view('expenses.edit', compact('expense', 'categories', 'branches'));
    }

    public function update(Request $request, \App\Models\Expense $expense)
    {
        $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'branch_id' => 'required|exists:branches,id',
            'payment_method' => 'required|in:cash,bank,vault',
            'beneficiary' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'attachment' => 'nullable|image|mimes:jpg,png,pdf|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('attachment')) {
            // Delete old attachment
            if ($expense->attachment) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($expense->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('expense-attachments', 'public');
        }

        $expense->update($data);

return redirect()->route('expenses.expenses.index')->with('success', 'تم تعديل المصروف بنجاح');
    }

    public function destroy(\App\Models\Expense $expense)
    {
        // Delete attachment if exists
        if ($expense->attachment) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($expense->attachment);
        }

        $expense->delete();

return redirect()->route('expenses.expenses.index')->with('success', 'تم حذف المصروف بنجاح');
    }
}

