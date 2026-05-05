<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use App\Models\User;
use Illuminate\Http\Request;

class AllowanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('hr-view');
        
        $query = Allowance::with('employee', 'issuer', 'receiver');
        
        // البحث عن الموظف
        if ($request->search) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        
        // التصفية حسب الحالة
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        // التصفية حسب النوع
        if ($request->item_type) {
            $query->where('item_type', $request->item_type);
        }
        
        $allowances = $query->orderByDesc('created_at')->paginate(20);
        
        // الإحصائيات
        $statistics = [
            'total' => Allowance::count(),
            'active' => Allowance::where('status', 'active')->count(),
            'returned' => Allowance::where('status', 'returned')->count(),
            'missing' => Allowance::where('status', 'missing')->count(),
        ];
        
        return view('hr.allowances.index', compact('allowances', 'statistics'));
    }

    public function create()
    {
        $this->authorize('hr-manage');
        
        $employees = User::all();
        $itemTypes = ['cash', 'device', 'inventory', 'other'];
        
        return view('hr.allowances.create', compact('employees', 'itemTypes'));
    }

    public function store(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'item_type' => 'required|in:cash,device,inventory,other',
            'description' => 'required|string',
            'amount' => 'nullable|numeric|min:0',
            'issued_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);
        
        $validated['issued_by'] = auth()->id();
        $validated['status'] = 'active';
        
        $allowance = Allowance::create($validated);
        
        return redirect()->route('hr.allowances.show', $allowance)->with('success', 'تم تسجيل العهدة بنجاح');
    }

    public function show(Allowance $allowance)
    {
        $allowance->load('employee', 'issuer', 'receiver');
        
        return view('hr.allowances.show', compact('allowance'));
    }

    public function edit(Allowance $allowance)
    {
        $this->authorize('hr-manage');
        
        if ($allowance->status !== 'active') {
            return redirect()->back()->with('error', 'لا يمكن تعديل عهدة غير نشطة');
        }
        
        $itemTypes = ['cash', 'device', 'inventory', 'other'];
        return view('hr.allowances.edit', compact('allowance', 'itemTypes'));
    }

    public function update(Request $request, Allowance $allowance)
    {
        $this->authorize('hr-manage');
        
        if ($allowance->status !== 'active') {
            return redirect()->back()->with('error', 'لا يمكن تعديل عهدة غير نشطة');
        }
        
        $validated = $request->validate([
            'item_type' => 'required|in:cash,device,inventory,other',
            'description' => 'required|string',
            'amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string'
        ]);
        
        $allowance->update($validated);
        
        return redirect()->route('hr.allowances.show', $allowance)->with('success', 'تم تحديث العهدة');
    }

    public function returnItem(Request $request, Allowance $allowance)
    {
        $this->authorize('hr-manage');
        
        if ($allowance->status === 'returned') {
            return redirect()->back()->with('warning', 'العهدة مسجلة كمرتجعة بالفعل');
        }
        
        $allowance->update([
            'status' => 'returned',
            'return_date' => $request->return_date ?? now()->date,
            'received_by' => auth()->id(),
            'notes' => $request->notes ?? $allowance->notes
        ]);
        
        return redirect()->route('hr.allowances.show', $allowance)->with('success', 'تم تسجيل استرجاع العهدة');
    }

    public function markMissing(Request $request, Allowance $allowance)
    {
        $this->authorize('hr-manage');
        
        $allowance->update([
            'status' => 'missing',
            'return_date' => now()->date,
            'notes' => $request->notes ?? $allowance->notes
        ]);
        
        return redirect()->route('hr.allowances.show', $allowance)->with('success', 'تم تسجيل العهدة كمفقودة');
    }

    public function destroy(Allowance $allowance)
    {
        $this->authorize('hr-manage');
        
        if ($allowance->status !== 'active') {
            return redirect()->back()->with('error', 'لا يمكن حذف عهدة غير نشطة');
        }
        
        $allowance->delete();
        
        return redirect()->route('hr.allowances.index')->with('success', 'تم حذف العهدة');
    }

    public function employeeAllowances()
    {
        $employee = auth()->user();
        
        $allowances = Allowance::where('employee_id', $employee->id)
                              ->with('issuer', 'receiver')
                              ->orderByDesc('created_at')
                              ->paginate(10);
        
        return view('hr.allowances.employee-allowances', compact('allowances'));
    }

    public function activeAllowancesReport(Request $request)
    {
        $this->authorize('hr-view');
        
        $allowances = Allowance::where('status', 'active')
                              ->with('employee', 'issuer')
                              ->orderBy('issued_date')
                              ->paginate(50);
        
        $summary = [
            'total_items' => Allowance::where('status', 'active')->count(),
            'cash_items' => Allowance::where('status', 'active')->where('item_type', 'cash')->sum('amount'),
            'devices' => Allowance::where('status', 'active')->where('item_type', 'device')->count(),
            'inventory_items' => Allowance::where('status', 'active')->where('item_type', 'inventory')->count(),
        ];
        
        return view('hr.allowances.report', compact('allowances', 'summary'));
    }
}
