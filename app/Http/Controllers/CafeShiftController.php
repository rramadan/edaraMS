<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\ShiftExpense;
use App\Models\CafeOrder;
use Illuminate\Http\Request;

class CafeShiftController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        $shifts = Shift::where('branch_id', $branchId)
            ->with(['user', 'orders'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('cafe.shifts.index', compact('shifts'));
    }

    public function openShift(Request $request)
    {
        $request->validate([
            'start_cash' => 'required|numeric|min:0',
        ]);

        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $userId = auth()->id();

        // Check for already open shift
        $openShift = Shift::getOpenShift($branchId, $userId);
        if ($openShift) {
            return redirect()->back()->with('error', 'لديك شيفت مفتوح بالفعل');
        }

        $shift = Shift::create([
            'branch_id' => $branchId,
            'user_id' => $userId,
            'start_cash' => $request->start_cash,
            'status' => 'open',
            'start_time' => now(),
        ]);

        return redirect()->back()->with('success', 'تم فتح الشيفت بنجاح');
    }

    public function closeShift(Request $request)
    {
        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'end_cash' => 'required|numeric|min:0',
        ]);

        $shift = Shift::findOrFail($request->shift_id);
        
        if ($shift->status === 'closed') {
            return redirect()->back()->with('error', 'الشيفت مغلق بالفعل');
        }

        $shift->close($request->end_cash);

        return redirect()->back()->with('success', 'تم إغلاق الشيفت بنجاح');
    }

    public function addExpense(Request $request)
    {
        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:expense,return',
        ]);

        $shift = Shift::findOrFail($request->shift_id);
        
        if ($shift->status === 'closed') {
            return redirect()->back()->with('error', 'الشيفت مغلق');
        }

        ShiftExpense::create([
            'shift_id' => $shift->id,
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'description' => $request->description,
            'type' => $request->type,
        ]);

        return redirect()->back()->with('success', 'تم تسجيل المصروف بنجاح');
    }

    public function show($id)
    {
        $shift = Shift::with(['user', 'orders', 'expenses'])
            ->findOrFail($id);

        return view('cafe.shifts.show', compact('shift'));
    }

    public function currentShift()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $userId = auth()->id();

        $shift = Shift::getOpenShift($branchId, $userId);
        
        if ($shift) {
            $shift->load(['orders', 'expenses']);
        }

        return response()->json($shift);
    }

    public function addReturn(Request $request)
    {
        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        $shift = Shift::findOrFail($request->shift_id);
        
        if ($shift->status === 'closed') {
            return redirect()->back()->with('error', 'الشيفت مغلق');
        }

        ShiftExpense::create([
            'shift_id' => $shift->id,
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'description' => $request->description,
            'type' => 'return',
        ]);

        return redirect()->back()->with('success', 'تم تسجيل الإرتجاع بنجاح');
    }

    public function getStats(Request $request)
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $userId = auth()->id();

        // Get date range from request or use today
        $date = $request->get('date', now()->toDateString());
        
        $shifts = Shift::where('branch_id', $branchId)
            ->whereDate('created_at', $date)
            ->with(['user', 'orders', 'expenses'])
            ->get();

        $totalSales = $shifts->sum(function($shift) {
            return $shift->orders->sum('total_amount');
        });

        $totalExpenses = $shifts->sum(function($shift) {
            return $shift->expenses->where('type', 'expense')->sum('amount');
        });

        $totalReturns = $shifts->sum(function($shift) {
            return $shift->expenses->where('type', 'return')->sum('amount');
        });

        return response()->json([
            'shifts' => $shifts,
            'total_sales' => $totalSales,
            'total_expenses' => $totalExpenses,
            'total_returns' => $totalReturns,
            'net' => $totalSales - $totalExpenses + $totalReturns,
        ]);
    }
}
