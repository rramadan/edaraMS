<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Branch;
use App\Models\Trip;
use App\Models\Fine;
use App\Models\DriverCustody;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DriverController extends Controller
{
    /**
     * Display a listing of the drivers.
     */
    public function index(Request $request)
    {
        $query = Driver::with('branch');

        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone_number', 'like', '%' . $request->search . '%')
                  ->orWhere('license_number', 'like', '%' . $request->search . '%');
        }

        $drivers = $query->orderBy('name', 'asc')->paginate(15);
        $branches = Branch::all();

        return view('transport.drivers.index', compact('drivers', 'branches'));
    }

    /**
     * Show the form for creating a new driver.
     */
    public function create()
    {
        $branches = Branch::all();
        return view('transport.drivers.create', compact('branches'));
    }

    /**
     * Store a newly created driver in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'phone_number' => 'required|string|max:20',
            'license_number' => 'required|string|max:50|unique:drivers,license_number',
            'license_type' => 'nullable|string|max:50',
            'license_expiry_date' => 'nullable|date',
            'license_image' => 'nullable|image|max:2048',
            'salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'required|in:نشط,غير نشط,في إجازة,موقوف',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('license_image')) {
            $validated['license_image'] = $request->file('license_image')->store('driver_licenses', 'public');
        }

        Driver::create($validated);

        return redirect()->route('transport.drivers.index')
            ->with('success', 'تم إضافة السائق بنجاح');
    }

    /**
     * Display the specified driver.
     */
    public function show(Driver $driver)
    {
        $driver->load(['branch', 'trips.vehicle']);

        // Calculate statistics
        $totalTrips = $driver->trips()->count();
        $totalNolon = $driver->trips()->sum('trip_cost');
        $totalFines = $driver->fines()->sum('amount');
        
        // Calculate total fuel for all trips
        $totalFuel = 0;
        foreach ($driver->trips as $trip) {
            $totalFuel += $trip->fuelRecords()->sum('total_fuel_cost');
        }
        
        // Driver's share: Total Nolon × Driver Percentage (without fuel or any expenses)
        $driverShare = 0;
        if ($driver->commission_rate > 0) {
            $driverShare = ($totalNolon * $driver->commission_rate) / 100;
        }

        // Recent trips
        $recentTrips = $driver->trips()->with('vehicle')->latest()->take(10)->get();

        // Pending fines
        $pendingFines = $driver->fines()->where('is_paid', false)->get();

        // Active custody
        $activeCustody = $driver->driverCustodies()
            ->where('status', 'مفتوح')
            ->orderBy('custody_date', 'desc')
            ->first();

        return view('transport.drivers.show', compact(
            'driver', 'totalTrips', 'totalNolon', 'totalFines',
            'driverShare', 'recentTrips', 'pendingFines', 'activeCustody'
        ));
    }

    /**
     * Show the form for editing the specified driver.
     */
    public function edit(Driver $driver)
    {
        $branches = Branch::all();
        return view('transport.drivers.edit', compact('driver', 'branches'));
    }

    /**
     * Update the specified driver in storage.
     */
    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'phone_number' => 'required|string|max:20',
            'license_number' => 'required|string|max:50|unique:drivers,license_number,' . $driver->id,
            'license_type' => 'nullable|string|max:50',
            'license_expiry_date' => 'nullable|date',
            'license_image' => 'nullable|image|max:2048',
            'salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'required|in:نشط,غير نشط,في إجازة,موقوف',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('license_image')) {
            $validated['license_image'] = $request->file('license_image')->store('driver_licenses', 'public');
        }

        $driver->update($validated);

        return redirect()->route('transport.drivers.show', $driver->id)
            ->with('success', 'تم تحديث بيانات السائق بنجاح');
    }

    /**
     * Remove the specified driver from storage.
     */
    public function destroy(Driver $driver)
    {
        // Check if driver has trips
        if ($driver->trips()->count() > 0) {
            return redirect()->route('transport.drivers.index')
                ->with('error', 'لا يمكن حذف السائق لوجود رحلات مرتبطة به');
        }

        $driver->delete();

        return redirect()->route('transport.drivers.index')
            ->with('success', 'تم حذف السائق بنجاح');
    }

    /**
     * Display driver alerts (license expiry, etc.)
     */
    public function alerts(Driver $driver)
    {
        $alerts = [];

        // Check license expiry
        if ($driver->license_expiry_date) {
            $daysUntilExpiry = Carbon::now()->diffInDays($driver->license_expiry_date, false);
            
            if ($daysUntilExpiry < 0) {
                $alerts[] = [
                    'type' => 'danger',
                    'message' => 'رخصة السائق منتهية منذ ' . abs($daysUntilExpiry) . ' يوم',
                    'icon' => 'exclamation-circle'
                ];
            } elseif ($daysUntilExpiry <= 30) {
                $alerts[] = [
                    'type' => 'warning',
                    'message' => 'رخصة السائق ستنتهي خلال ' . $daysUntilExpiry . ' يوم',
                    'icon' => 'exclamation-triangle'
                ];
            }
        }

        // Check pending fines
        $pendingFines = $driver->fines()->where('is_paid', false)->count();
        if ($pendingFines > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => 'لدى السائق ' . $pendingFines . ' غرامة غير مسددة',
                'icon' => 'exclamation-triangle'
            ];
        }

        // Check active custody
        $activeCustody = $driver->driverCustodies()
            ->where('status', 'مفتوح')
            ->first();
        if ($activeCustody) {
            $alerts[] = [
                'type' => 'info',
                'message' => 'لدى السائق عهدة مفتوحة بقيمة ' . number_format($activeCustody->remaining_amount, 2),
                'icon' => 'info-circle'
            ];
        }

        return view('transport.drivers.alerts', compact('driver', 'alerts'));
    }

    /**
     * Get driver statistics for AJAX.
     */
    public function stats(Driver $driver)
    {
        $totalTrips = $driver->trips()->count();
        $totalNolon = $driver->trips()->sum('trip_cost');
        $totalFines = $driver->fines()->sum('amount');
        
        // Calculate total fuel for all trips
        $totalFuel = 0;
        foreach ($driver->trips as $trip) {
            $totalFuel += $trip->fuelRecords()->sum('total_fuel_cost');
        }
        
        // Driver's share: Total Nolon × Driver Percentage (without fuel or any expenses)
        $driverShare = 0;
        if ($driver->commission_rate > 0) {
            $driverShare = ($totalNolon * $driver->commission_rate) / 100;
        }

        return response()->json([
            'total_trips' => $totalTrips,
            'total_nolon' => $totalNolon,
            'total_fines' => $totalFines,
            'driver_share' => $driverShare,
            'commission_rate' => $driver->commission_rate,
        ]);
    }

    /**
     * Get all expiring licenses within given days.
     */
    public function expiringLicenses($days = 30)
    {
        $expiryDate = Carbon::now()->addDays($days);
        
        $drivers = Driver::where('license_expiry_date', '<=', $expiryDate)
            ->where('license_expiry_date', '>=', Carbon::now())
            ->orderBy('license_expiry_date', 'asc')
            ->get();

        return response()->json($drivers);
    }
}
