<?php

namespace App\Http\Controllers;

use App\Models\Payslip;
use App\Models\Advance;
use App\Models\Commission;
use App\Helpers\ArabicHelper;
use Illuminate\Http\Request;
use PDF;

class PayslipController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('hr-view');
        
        $query = Payslip::with(['employee', 'salary.employee']);
        
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->month && $request->year) {
            $query->where('month', $request->month)
                  ->where('year', $request->year);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $payslips = $query->paginate(20);
        
        return view('hr.payslip.index', compact('payslips'));
    }

    public function show(Payslip $payslip)
    {
        $payslip->load('employee', 'salary', 'creator', 'approver');
        
        return view('hr.payslip.show', compact('payslip'));
    }

    public function edit(Payslip $payslip)
    {
        $this->authorize('hr-manage');
        
        if ($payslip->status !== 'draft') {
            return redirect()->back()->with('error', 'لا يمكن تعديل كروت راتب معتمدة');
        }
        
        return view('hr.payslip.edit', compact('payslip'));
    }

    public function update(Request $request, Payslip $payslip)
    {
        $this->authorize('hr-manage');
        
        if ($payslip->status !== 'draft') {
            return redirect()->back()->with('error', 'لا يمكن تعديل كروت راتب معتمدة');
        }
        
        $validated = $request->validate([
            'basic_salary' => 'required|numeric|min:0',
            'additions' => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
            'commissions' => 'required|numeric|min:0',
'advances_deducted' => 'required|numeric|min:0',
            'attendance_deduction' => 'required|numeric|min:0',
            'absent_days' => 'integer|min:0',
            'daily_salary' => 'numeric|min:0',
            'notes' => 'nullable|string'
        ]);
        
        // Calculate net_salary using the NEW submitted values, not the old ones
        $validated['net_salary'] = 
            $validated['basic_salary'] +
            ($validated['additions'] ?? 0) +
            ($validated['commissions'] ?? 0) -
            ($validated['deductions'] ?? 0) -
            ($validated['advances_deducted'] ?? 0);
        
        $validated['net_salary'] = max(0, $validated['net_salary']);
        
        $payslip->update($validated);
        
        return redirect()->route('hr.payslips.show', $payslip)->with('success', 'تم تحديث كروت الراتب بنجاح');
    }

    public function approve(Payslip $payslip)
    {
        $this->authorize('hr-manage');
        
        if ($payslip->status !== 'draft') {
            return redirect()->back()->with('warning', 'كروت الراتب معتمدة بالفعل');
        }
        
        $payslip->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);
        
        return redirect()->route('hr.payslips.show', $payslip)->with('success', 'تم اعتماد كروت الراتب');
    }

    public function markAsPaid(Payslip $payslip)
    {
        $this->authorize('hr-manage');
        
        if ($payslip->status !== 'approved') {
            return redirect()->back()->with('error', 'يجب اعتماد كروت الراتب أولاً');
        }
        
        $payslip->update([
            'status' => 'paid',
            'paid_date' => now()->date,
        ]);
        
        return redirect()->route('hr.payslips.show', $payslip)->with('success', 'تم تحديد كروت الراتب كمدفوعة');
    }

    public function printPayslip(Payslip $payslip)
    {
        $payslip->load('employee', 'salary');
        
        return view('hr.payslip.print', compact('payslip'));
    }

    public function exportPDF(Payslip $payslip)
    {
        $payslip->load('employee', 'salary');
        
        // Prepare data with Arabic text properly handled
        $data = [
            'payslip' => $payslip,
            'employee_name' => $payslip->employee?->name ?? 'N/A',
            'employee_id' => $payslip->employee?->id ?? 'N/A',
            'employee_position' => $payslip->employee?->position ?? 'N/A',
            'employee_department' => $payslip->employee?->department ?? 'N/A',
        ];
        
        // Create PDF with HTML5 parser and Unicode support
        $html = view('hr.payslip.pdf', $data)->render();
        
        // Configure DOMPDF options
        $pdf = PDF::loadHTML($html);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('enableUnicode', true);
        $pdf->setOption('defaultFont', 'DejaVu Sans');
        $pdf->setOption('isFontSubsettingEnabled', false);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('payslip_' . $payslip->id . '.pdf');
    }

    public function bulkExport(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
        ]);
        
        $payslips = Payslip::where('month', $validated['month'])
                           ->where('year', $validated['year'])
                           ->get();
        
        if ($payslips->isEmpty()) {
            return redirect()->back()->with('error', 'لم يتم العثور على كروت رواتب للشهر المحدد');
        }
        
        return view('hr.payslip.bulk-export', compact('payslips'));
    }

    public function calculateCommission(Payslip $payslip)
    {
        $payrollService = app(\App\HR\Services\PayrollService::class);
        $payrollService->refreshPayslip($payslip);

        return redirect()->route('hr.payslips.show', $payslip)->with('success', 'تم حساب العمولة');
    }

    public function deductAdvances(Payslip $payslip)
    {
        $payrollService = app(\App\HR\Services\PayrollService::class);
        $payrollService->refreshPayslip($payslip);

        return redirect()->route('hr.payslips.show', $payslip)->with('success', 'تم خصم السلف');
    }

    public function destroy(Payslip $payslip)
    {
        $this->authorize('hr-manage');
        
        if ($payslip->status !== 'draft') {
            return redirect()->back()->with('error', 'لا يمكن حذف كروت راتب معتمدة');
        }
        
        $payslip->delete();
        
        return redirect()->route('hr.payslips.index')->with('success', 'تم حذف كروت الراتب');
    }
}
