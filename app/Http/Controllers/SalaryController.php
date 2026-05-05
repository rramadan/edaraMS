<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Payslip;
use App\Models\User;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('hr-manage');
        
        $salaries = Salary::with('employee')->paginate(20);
        
        return view('hr.salary.index', compact('salaries'));
    }

    public function create()
    {
        $this->authorize('hr-manage');
        
        $employees = User::has('employee')->get();
        return view('hr.salary.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id|unique:salaries,employee_id',
            'base_salary' => 'required|numeric|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'commission_type' => 'required|in:fixed_rate,sales_based,invoices_based',
            'effective_date' => 'required|date',
            'end_date' => 'nullable|date|after:effective_date'
        ]);
        
        $salary = Salary::create($validated);
        
        return redirect()->route('hr.salaries.show', $salary)->with('success', 'تم إنشاء بيان الراتب بنجاح');
    }

    public function show(Salary $salary)
    {
        $salary->load('employee', 'components', 'payslips');
        
        return view('hr.salary.show', compact('salary'));
    }

    public function edit(Salary $salary)
    {
        $this->authorize('hr-manage');
        
        $salary->load('components');
        return view('hr.salary.edit', compact('salary'));
    }

    public function update(Request $request, Salary $salary)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'commission_type' => 'required|in:fixed_rate,sales_based,invoices_based',
            'effective_date' => 'required|date',
            'end_date' => 'nullable|date|after:effective_date',
            'is_active' => 'nullable|boolean'
        ]);
        
        $salary->update($validated);
        
        return redirect()->route('hr.salaries.show', $salary)->with('success', 'تم تحديث الراتب بنجاح');
    }

    public function destroy(Salary $salary)
    {
        $this->authorize('hr-manage');
        
        if ($salary->payslips()->exists()) {
            return redirect()->back()->with('error', 'لا يمكن حذف راتب له كروت راتب مرتبطة');
        }
        
        $salary->components()->delete();
        $salary->delete();
        
        return redirect()->route('hr.salaries.index')->with('success', 'تم حذف الراتب بنجاح');
    }

    public function addComponent(Request $request, Salary $salary)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:addition,deduction',
            'amount' => 'required|numeric|min:0',
            'is_percentage' => 'nullable|boolean',
            'description' => 'nullable|string'
        ]);
        
        $salary->components()->create($validated);
        
        return redirect()->route('hr.salaries.show', $salary)->with('success', 'تم إضافة عنصر الراتب بنجاح');
    }

    public function removeComponent(Request $request, Salary $salary)
    {
        $this->authorize('hr-manage');
        
        $salary->components()->findOrFail($request->component_id)->delete();
        
        return redirect()->route('hr.salaries.show', $salary)->with('success', 'تم حذف عنصر الراتب بنجاح');
    }

    public function generatePayslip(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020'
        ]);
        
        $existing = Payslip::where('employee_id', $validated['employee_id'])
                           ->where('month', $validated['month'])
                           ->where('year', $validated['year'])
                           ->first();
        
        if ($existing) {
            return redirect()->back()->with('warning', 'كروت الراتب موجودة بالفعل للشهر المحدد');
        }
        
        $employee = User::findOrFail($validated['employee_id']);
        $salary = $employee->salary ?? null;
        
        if (!$salary) {
            return redirect()->back()->with('error', 'لم يتم تعيين راتب لهذا الموظف');
        }
        
        $payrollService = app(\App\HR\Services\PayrollService::class);
        $payslip = $payrollService->generatePayslipForSalary(
            $salary,
            $validated['month'],
            $validated['year'],
            auth()->id()
        );
        
        return redirect()->route('hr.payslips.show', $payslip)->with('success', 'تم إنشاء كروت الراتب بنجاح');
    }
}
