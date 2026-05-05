<?php

namespace App\Http\Controllers;

use App\Models\Advance;
use App\Models\User;
use Illuminate\Http\Request;

class AdvanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('hr-view');
        
        $query = Advance::with(['employee', 'approver']);
        
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $advances = $query->paginate(20);
        $statuses = ['pending', 'approved', 'rejected', 'paid'];
        
        return view('hr.advance.index', compact('advances', 'statuses'));
    }

    public function create()
    {
        $this->authorize('hr-create');
        
        $employees = User::has('employee')->get();
        return view('hr.advance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->authorize('hr-create');
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'reason' => 'required|string',
            'installments' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);
        
        $validated['request_date'] = now()->toDateString();
        $validated['status'] = 'pending';
        
        $advance = Advance::create($validated);
        
        return redirect()->route('hr.advances.show', $advance)->with('success', 'تم تسجيل الطلب بنجاح');
    }

    public function show(Advance $advance)
    {
        $advance->load('employee', 'approver');
        
        return view('hr.advance.show', compact('advance'));
    }

    public function edit(Advance $advance)
    {
        $this->authorize('hr-manage');
        
        if ($advance->status !== 'pending') {
            return redirect()->back()->with('error', 'لا يمكن تعديل سلفة معتمدة');
        }
        
        $employees = User::has('employee')->get();
        return view('hr.advance.edit', compact('advance', 'employees'));
    }

    public function update(Request $request, Advance $advance)
    {
        $this->authorize('hr-manage');
        
        if ($advance->status !== 'pending') {
            return redirect()->back()->with('error', 'لا يمكن تعديل سلفة معتمدة');
        }
        
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'reason' => 'required|string',
            'installments' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);
        
        $advance->update($validated);
        
        return redirect()->route('hr.advances.show', $advance)->with('success', 'تم تحديث الطلب');
    }

    public function approve(Request $request, Advance $advance)
    {
        $this->authorize('hr-manage');
        
        if ($advance->status !== 'pending') {
            return redirect()->back()->with('warning', 'الطلب معتمد بالفعل');
        }
        
        $validated = $request->validate([
            'started_deducting_from' => 'required|date'
        ]);
        
        $advance->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_date' => now()->toDateString(),
            'started_deducting_from' => $validated['started_deducting_from']
        ]);
        
        return redirect()->route('hr.advances.show', $advance)->with('success', 'تم اعتماد الطلب');
    }

    public function reject(Request $request, Advance $advance)
    {
        $this->authorize('hr-manage');
        
        if ($advance->status !== 'pending') {
            return redirect()->back()->with('warning', 'الطلب تم معالجته بالفعل');
        }
        
        $advance->update([
            'status' => 'rejected',
            'notes' => $request->rejection_reason ?? $advance->notes
        ]);
        
        return redirect()->route('hr.advances.index')->with('success', 'تم رفض الطلب');
    }

    public function destroy(Advance $advance)
    {
        $this->authorize('hr-manage');
        
        if ($advance->status !== 'pending') {
            return redirect()->back()->with('error', 'لا يمكن حذف سلفة معتمدة');
        }
        
        $advance->delete();
        
        return redirect()->route('hr.advances.index')->with('success', 'تم حذف الطلب');
    }

    public function myAdvances()
    {
        $employee = auth()->user();
        
        $advances = Advance::where('employee_id', $employee->id)
                           ->with('approver')
                           ->orderByDesc('created_at')
                           ->paginate(10);
        
        return view('hr.advance.my-advances', compact('advances'));
    }

    public function requestAdvance(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:100',
            'reason' => 'required|string|min:10',
            'installments' => 'required|integer|min:1|max:12'
        ]);
        
        $validated['employee_id'] = auth()->id();
        $validated['request_date'] = now()->date;
        $validated['status'] = 'pending';
        
        Advance::create($validated);
        
        return redirect()->back()->with('success', 'تم إرسال طلب السلفة بنجاح');
    }
}
