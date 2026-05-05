<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\User;
use App\Models\SalesInvoice;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('hr-view');
        
        $query = Commission::with('employee');
        
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->month && $request->year) {
            $query->where('month', $request->month)
                  ->where('year', $request->year);
        }
        
        $commissions = $query->paginate(20);
        
        return view('hr.commission.index', compact('commissions'));
    }

    public function create()
    {
        $this->authorize('hr-manage');
        
        $employees = User::has('employee')->get();
        return view('hr.commission.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
            'calculation_type' => 'required|in:fixed_rate,sales_based,invoices_based',
            'commission_rate' => 'required|numeric|min:0',
            'total_sales' => 'required|numeric|min:0',
            'number_of_invoices' => 'required|integer|min:0',
            'bonus_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string'
        ]);
        
        // Calculate commission
        $commission = new Commission($validated);
        $commission->commission_amount = $commission->calculateCommission();
        $commission->save();
        
        // Check for sales milestone bonus
        if ($commission->total_sales >= 50000) {
            $bonusAmount = ($commission->total_sales - 50000) * 0.05;
            $commission->bonus_amount = $bonusAmount;
            $commission->save();
        }
        
        return redirect()->route('hr.commissions.show', $commission)->with('success', 'تم حساب العمولة بنجاح');
    }

    public function show(Commission $commission)
    {
        $commission->load('employee');
        
        return view('hr.commission.show', compact('commission'));
    }

    public function edit(Commission $commission)
    {
        $this->authorize('hr-manage');
        
        $employees = User::has('employee')->get();
        return view('hr.commission.edit', compact('commission', 'employees'));
    }

    public function update(Request $request, Commission $commission)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'calculation_type' => 'required|in:fixed_rate,sales_based,invoices_based',
            'commission_rate' => 'required|numeric|min:0',
            'total_sales' => 'required|numeric|min:0',
            'number_of_invoices' => 'required|integer|min:0',
            'bonus_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string'
        ]);
        
        $commission->update($validated);
        
        // Recalculate
        $commission->commission_amount = $commission->calculateCommission();
        $commission->save();
        
        return redirect()->route('hr.commissions.show', $commission)->with('success', 'تم تحديث العمولة');
    }

    public function destroy(Commission $commission)
    {
        $this->authorize('hr-manage');
        
        $commission->delete();
        
        return redirect()->route('hr.commissions.index')->with('success', 'تم حذف العمولة');
    }

    public function calculateForMonth(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020'
        ]);
        
        $employees = User::has('employee')->with('employee')->get();
        
        foreach ($employees as $employee) {
            $sales = SalesInvoice::where('employee_id', $employee->id)
                                 ->whereMonth('invoice_date', $validated['month'])
                                 ->whereYear('invoice_date', $validated['year'])
                                 ->sum('total_amount');
            
            $invoiceCount = SalesInvoice::where('employee_id', $employee->id)
                                       ->whereMonth('invoice_date', $validated['month'])
                                       ->whereYear('invoice_date', $validated['year'])
                                       ->count();
            
            $salary = $employee->salary;
            if (!$salary) continue;
            
            Commission::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'month' => $validated['month'],
                    'year' => $validated['year']
                ],
                [
                    'total_sales' => $sales,
                    'number_of_invoices' => $invoiceCount,
                    'commission_rate' => $salary->commission_rate,
                    'calculation_type' => $salary->commission_type,
                    'commission_amount' => 0,
                    'bonus_amount' => 0
                ]
            );
        }
        
        return redirect()->back()->with('success', 'تم حساب العمولات للشهر');
    }

    public function employeeReport(Request $request)
    {
        $employee = auth()->user();
        
        $commissions = Commission::where('employee_id', $employee->id)
                                ->orderByDesc('year')
                                ->orderByDesc('month')
                                ->paginate(12);
        
        return view('hr.commission.employee-report', compact('commissions'));
    }
}
