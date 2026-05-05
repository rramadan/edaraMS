<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if (!auth()->user()->canViewHR()) {
            abort(403, 'غير مصرح بعرض بيانات الموارد البشرية');
        }
        
        $query = Attendance::with('employee');
        
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->month && $request->year) {
            $query->whereMonth('attendance_date', $request->month)
                  ->whereYear('attendance_date', $request->year);
        }
        
        $attendances = $query->paginate(20);
        $employees = User::has('employee')->get();
        
        $attendances->each(function ($attendance) {
            $attendance->user = $attendance->employee;
        });
        return view('hr.attendance.index', compact('attendances', 'employees'));
    }

    public function create()
    {
        if (!auth()->user()->canManageHR()) {
            abort(403, 'غير مصرح');
        }

        $employees = User::has('employee')->get();
        return view('hr.attendance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->canManageHR()) {
            abort(403, 'غير مصرح');
        }
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'check_in' => 'nullable|date_format:Y-m-d H:i',
            'check_out' => 'nullable|date_format:Y-m-d H:i|after:check_in',
            'attendance_date' => 'required|date',
            'is_late' => 'nullable|boolean',
            'is_absent' => 'nullable|boolean',
            'notes' => 'nullable|string'
        ]);
        
        $attendance = Attendance::create($validated);
        $attendance->calculateWorkedHours()->save();
        
        return redirect()->route('hr.attendance.index')->with('success', 'تم تسجيل الحضور بنجاح');
    }

    public function show(Attendance $attendance)
    {
        return view('hr.attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        if (!auth()->user()->canManageHR()) {
            abort(403, 'غير مصرح');
        }

        $employees = User::has('employee')->get();
        return view('hr.attendance.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        if (!auth()->user()->canManageHR()) {
            abort(403, 'غير مصرح');
        }
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'check_in' => 'nullable|date_format:Y-m-d H:i',
            'check_out' => 'nullable|date_format:Y-m-d H:i|after:check_in',
            'attendance_date' => 'required|date',
            'is_late' => 'nullable|boolean',
            'is_absent' => 'nullable|boolean',
            'notes' => 'nullable|string'
        ]);
        
        $attendance->update($validated);
        $attendance->calculateWorkedHours()->save();
        
        return redirect()->route('hr.attendance.show', $attendance)->with('success', 'تم تحديث الحضور بنجاح');
    }

    public function destroy(Attendance $attendance)
    {
        if (!auth()->user()->canManageHR()) {
            abort(403, 'غير مصرح');
        }

        $attendance->delete();
    }

    public function checkIn(Request $request)
    {
        $employee = auth()->user();
        
        $today = Carbon::today();
        $existing = Attendance::where('employee_id', $employee->id)
                              ->where('attendance_date', $today)
                              ->first();
        
        if ($existing && $existing->check_in) {
            return redirect()->back()->with('warning', 'تم تسجيل دخولك بالفعل اليوم');
        }
        
        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'check_in' => now(),
            'attendance_date' => $today,
            'is_late' => now()->hour >= 9
        ]);
        
        return redirect()->back()->with('success', 'تم تسجيل دخولك بنجاح');
    }

    public function checkOut(Request $request)
    {
        $employee = auth()->user();
        
        $today = Carbon::today();
        $attendance = Attendance::where('employee_id', $employee->id)
                               ->where('attendance_date', $today)
                               ->first();
        
        if (!$attendance || $attendance->check_out) {
            return redirect()->back()->with('warning', 'لم يتم تسجيل دخول اليوم أو تم تسجيل خروج بالفعل');
        }
        
        $attendance->update([
            'check_out' => now(),
        ]);
        $attendance->calculateWorkedHours()->save();
        
        return redirect()->back()->with('success', 'تم تسجيل خروجك بنجاح');
    }

    public function monthlyReport(Request $request)
    {
        if (!auth()->user()->canViewHR()) {
            abort(403, 'غير مصرح');
        }
        
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;
        $employeeId = $request->employee_id;
        
        $query = Attendance::whereMonth('attendance_date', $month)
                          ->whereYear('attendance_date', $year);
        
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }
        
        $attendances = $query->with('employee')->orderBy('attendance_date')->get();
        $summary = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->where('is_absent', false)->count(),
            'absent_days' => $attendances->where('is_absent', true)->count(),
            'late_days' => $attendances->where('is_late', true)->count(),
        ];
        
        $attendances->each(function ($attendance) {
            $attendance->user = $attendance->employee;
        });
        return view('hr.attendance.monthly-report', compact('attendances', 'summary', 'month', 'year'));
    }
}
