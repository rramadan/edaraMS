<?php

namespace App\Http\Controllers;

use App\Models\Performance;
use App\Models\Attendance;
use App\Models\SalesInvoice;
use App\Models\User;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('hr-view');
        
        $query = Performance::with('employee', 'reviewer');
        
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->month && $request->year) {
            $query->where('month', $request->month)
                  ->where('year', $request->year);
        }
        
        $performances = $query->paginate(20);
        
        return view('hr.performance.index', compact('performances'));
    }

    public function create()
    {
        $this->authorize('hr-manage');
        
        $employees = User::has('employee')->get();
        return view('hr.performance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
            'total_sales' => 'required|numeric|min:0',
            'number_of_invoices' => 'required|integer|min:0',
            'returns_percentage' => 'required|numeric|min:0|max:100',
            'manager_rating' => 'required|numeric|min:0|max:5',
            'feedback' => 'nullable|string',
            'attendance_score' => 'required|numeric|min:0|max:5',
        ]);
        
        $performance = new Performance($validated);
        $performance->overall_score = $performance->calculateOverallScore();
        $performance->reviewed_by = auth()->id();
        $performance->review_date = now();
        $performance->save();
        
        return redirect()->route('hr.performances.show', $performance)->with('success', 'تم تسجيل تقييم الأداء');
    }

    public function show(Performance $performance)
    {
        $performance->load('employee', 'reviewer');
        
        return view('hr.performance.show', compact('performance'));
    }

    public function edit(Performance $performance)
    {
        $this->authorize('hr-manage');
        
        return view('hr.performance.edit', compact('performance'));
    }

    public function update(Request $request, Performance $performance)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'total_sales' => 'required|numeric|min:0',
            'number_of_invoices' => 'required|integer|min:0',
            'returns_percentage' => 'required|numeric|min:0|max:100',
            'manager_rating' => 'required|numeric|min:0|max:5',
            'feedback' => 'nullable|string',
            'attendance_score' => 'required|numeric|min:0|max:5',
        ]);
        
        $performance->update($validated);
        $performance->overall_score = $performance->calculateOverallScore();
        $performance->save();
        
        return redirect()->route('hr.performances.show', $performance)->with('success', 'تم تحديث التقييم');
    }

    public function destroy(Performance $performance)
    {
        $this->authorize('hr-manage');
        
        $performance->delete();
        
        return redirect()->route('performances.index')->with('success', 'تم حذف التقييم');
    }

    public function generateForMonth(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020'
        ]);
        
        $employees = User::has('employee')->get();
        $count = 0;
        
        foreach ($employees as $employee) {
            // Calculate attendance score
            $attendances = Attendance::where('employee_id', $employee->id)
                                    ->whereMonth('attendance_date', $validated['month'])
                                    ->whereYear('attendance_date', $validated['year'])
                                    ->get();
            
            $presentDays = $attendances->where('is_absent', false)->count();
            $totalDays = $attendances->count();
            $attendanceScore = $totalDays > 0 ? ($presentDays / $totalDays) * 5 : 0;
            
            // Calculate sales
            $sales = SalesInvoice::where('employee_id', $employee->id)
                                 ->whereMonth('invoice_date', $validated['month'])
                                 ->whereYear('invoice_date', $validated['year'])
                                 ->sum('total_amount');
            
            $invoiceCount = SalesInvoice::where('employee_id', $employee->id)
                                       ->whereMonth('invoice_date', $validated['month'])
                                       ->whereYear('invoice_date', $validated['year'])
                                       ->count();
            
            // Create or update performance
            $performance = Performance::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'month' => $validated['month'],
                    'year' => $validated['year']
                ],
                [
                    'total_sales' => $sales,
                    'number_of_invoices' => $invoiceCount,
                    'returns_percentage' => 0,
                    'manager_rating' => 3,
                    'attendance_score' => $attendanceScore,
                    'reviewed_by' => auth()->id(),
                    'review_date' => now()
                ]
            );
            
            $performance->overall_score = $performance->calculateOverallScore();
            $performance->save();
            
            $count++;
        }
        
        return redirect()->back()->with('success', "تم إنشاء $count تقييم أداء للشهر");
    }

    /**
     * Return JSON stats for a single employee for given month/year.
     * Used by the create form to pre-fill fields.
     */
    public function employeeStats(Request $request, \App\Models\User $employee)
    {
        $this->authorize('hr-manage');

        $month = $request->query('month', now()->month);
        $year = $request->query('year', now()->year);

        // Attendance score calculation (same logic as generateForMonth)
        $attendances = Attendance::where('employee_id', $employee->id)
                                ->whereMonth('attendance_date', $month)
                                ->whereYear('attendance_date', $year)
                                ->get();

        $presentDays = $attendances->where('is_absent', false)->count();
        $totalDays = $attendances->count();
        $attendanceScore = $totalDays > 0 ? ($presentDays / $totalDays) * 5 : 0;

        // Sales
        $sales = SalesInvoice::where('employee_id', $employee->id)
                             ->whereMonth('invoice_date', $month)
                             ->whereYear('invoice_date', $year)
                             ->sum('total_amount');

        $invoiceCount = SalesInvoice::where('employee_id', $employee->id)
                                   ->whereMonth('invoice_date', $month)
                                   ->whereYear('invoice_date', $year)
                                   ->count();

        return response()->json([
            'employee_id' => $employee->id,
            'total_sales' => $sales,
            'number_of_invoices' => $invoiceCount,
            'returns_percentage' => 0,
            'manager_rating' => 3,
            'attendance_score' => round($attendanceScore, 2),
        ]);
    }

    public function employeeReport(Request $request)
    {
        $employee = auth()->user();
        
        $performances = Performance::where('employee_id', $employee->id)
                                  ->with('reviewer')
                                  ->orderByDesc('year')
                                  ->orderByDesc('month')
                                  ->paginate(12);
        
        // Calculate average overall score
        $averageScore = Performance::where('employee_id', $employee->id)
                                  ->avg('overall_score');
        
        return view('hr.performance.employee-report', compact('performances', 'averageScore'));
    }
}
