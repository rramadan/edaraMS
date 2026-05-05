<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExpenseCategory;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\ExpenseCategory::query();

        if ($request->filled('search')) {
            $query->where('name_ar', 'like', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('status', 'desc')->orderBy('created_at', 'desc')->paginate(15);

        return view('expenses.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('expenses.categories.create');
    }

    public function store(Request $request)
    {
$this->validate($request, [
            'name_ar' => 'required|string|max:255|unique:expense_categories,name_ar',
            'description' => 'nullable|string|max:1000',
            'status' => 'boolean',
            'target' => 'nullable|string|max:255',
        ]);

        \App\Models\ExpenseCategory::create($request->all());

        return redirect()->route('expenses.categories.index')->with('success', 'تم إضافة نوع المصروف بنجاح');
    }

    public function show(\App\Models\ExpenseCategory $category)
    {
        return view('expenses.categories.show', compact('category'));
    }

    public function edit(\App\Models\ExpenseCategory $category)
    {
        return view('expenses.categories.edit', compact('category'));
    }

    public function update(Request $request, \App\Models\ExpenseCategory $category)
    {
$this->validate($request, [
            'name_ar' => 'required|string|max:255|unique:expense_categories,name_ar,' . $category->id,
            'description' => 'nullable|string|max:1000',
            'status' => 'boolean',
            'target' => 'nullable|string|max:255',
        ]);

        $category->update($request->all());

        return redirect()->route('expenses.categories.index')->with('success', 'تم تعديل نوع المصروف بنجاح');
    }

    public function destroy(\App\Models\ExpenseCategory $category)
    {
        if ($category->expenses()->count() > 0) {
            return redirect()->route('expenses.categories.index')->with('error', 'لا يمكن حذف نوع به مصروفات مرتبطة');
        }

        $category->delete();

        return redirect()->route('expenses.categories.index')->with('success', 'تم حذف نوع المصروف بنجاح');
    }
}
