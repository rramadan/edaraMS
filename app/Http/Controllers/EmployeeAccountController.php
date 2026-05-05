<?php

namespace App\Http\Controllers;

use App\HR\Services\PayrollService;
use App\Models\EmployeeTransaction;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeAccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request, PayrollService $payrollService)
    {
        $this->authorize('hr-manage');

        $employees = User::has('employee')->orderBy('name')->get();
        $selectedEmployee = null;
        $statement = null;

        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        if ($request->filled('employee_id')) {
            $selectedEmployee = User::has('employee')->findOrFail($request->input('employee_id'));
            $statement = $payrollService->getAccountStatement($selectedEmployee, $month, $year);
            $approvedAdvances = $payrollService->getApprovedAdvances($selectedEmployee, $month, $year);
        }

        return view('hr.account.index', compact(
            'employees',
            'selectedEmployee',
            'statement',
            'approvedAdvances',
            'month',
            'year'
        ));
    }

    public function settle(Request $request, PayrollService $payrollService)
    {
        $this->authorize('hr-manage');

        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
        ]);

        $employee = User::has('employee')->findOrFail($validated['employee_id']);
        $statement = $payrollService->getAccountStatement($employee, $validated['month'], $validated['year']);

        if ($statement['net_salary'] <= 0) {
            return redirect()->back()->with('warning', 'لا يوجد راتب صافٍ قابل للتسوية لهذا الشهر');
        }

        $existing = EmployeeTransaction::where('employee_id', $employee->id)
            ->where('type', 'settlement')
            ->where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('warning', 'تمت تسوية هذا الحساب لهذا الشهر بالفعل');
        }

        EmployeeTransaction::create([
            'employee_id' => $employee->id,
            'type' => 'settlement',
            'amount' => $statement['net_salary'],
            'month' => $validated['month'],
            'year' => $validated['year'],
            'notes' => 'تسوية راتب شهر ' . $validated['month'] . '/' . $validated['year'],
        ]);

        return redirect()->route('hr.accounts.index', [
            'employee_id' => $employee->id,
            'month' => $validated['month'],
            'year' => $validated['year'],
        ])->with('success', 'تمت تسوية الحساب بنجاح');
    }

    public function payment(Request $request)
    {
        $this->authorize('hr-manage');

        $employees = User::has('employee')->orderBy('name')->get();
        $selectedEmployee = null;

        if ($request->filled('employee_id')) {
            $selectedEmployee = User::has('employee')->find($request->employee_id);
        }

        return view('hr.account.payment', compact('employees', 'selectedEmployee'));
    }

    public function storePayment(Request $request, PayrollService $payrollService)
    {
        $this->authorize('hr-manage');

        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        $employee = User::has('employee')->findOrFail($validated['employee_id']);
        $balance = $payrollService->getEmployeeBalance($employee);

        if ($validated['amount'] > $balance) {
            return redirect()->back()->withInput()->with('error', 'المبلغ أكبر من رصيد الموظف الحالي');
        }

        EmployeeTransaction::create([
            'employee_id' => $employee->id,
            'type' => 'payment',
            'amount' => $validated['amount'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('hr.accounts.payment')->with('success', 'تم تسجيل عملية القبض بنجاح');
    }

    public function transactions(Request $request)
    {
        $this->authorize('hr-manage');

        $employees = User::has('employee')->orderBy('name')->get();
        $query = EmployeeTransaction::with('employee')->orderByDesc('created_at');

        $filters = $request->only(['employee_id', 'type', 'from_date', 'to_date']);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('hr.account.transactions', compact('employees', 'transactions', 'filters'));
    }

    public function print(Request $request, PayrollService $payrollService)
    {
        $this->authorize('hr-manage');

        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
        ]);

        $employee = User::has('employee')->findOrFail($validated['employee_id']);
        $statement = $payrollService->getAccountStatement($employee, $validated['month'], $validated['year']);
        $transactions = EmployeeTransaction::where('employee_id', $employee->id)
            ->orderByDesc('created_at')
            ->get();

        return view('hr.account.print', compact('employee', 'statement', 'transactions', 'validated'));
    }
}
