<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Branch;
use App\Models\Trip;
use App\Models\FuelRecord;
use App\Models\TollCard;
use App\Models\Fine;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    /**
     * Display a listing of the vehicles.
     */
    public function index(Request $request)
    {
        $query = Vehicle::with('branch');

        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where('plate_number', 'like', '%' . $request->search . '%')
                  ->orWhere('type', 'like', '%' . $request->search . '%');
        }

        $vehicles = $query->orderBy('created_at', 'desc')->paginate(15);
        $branches = Branch::all();

        return view('transport.vehicles.index', compact('vehicles', 'branches'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        $branches = Branch::all();
        return view('transport.vehicles.create', compact('branches'));
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:50|unique:vehicles,plate_number',
            'type' => 'required|string|max:100',
            'model' => 'nullable|string|max:50',
            'year' => 'nullable|integer|min:1900|max:2100',
            'chassis_number' => 'nullable|string|max:100',
            'load_capacity' => 'nullable|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'required|in:نشطة,صيانة,موقوفة',
            'current_km' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        Vehicle::create($validated);

        return redirect()->route('transport.vehicles.index')
            ->with('success', 'تم إضافة السيارة بنجاح');
    }

    /**
     * Display the specified vehicle.
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['branch', 'trips.driver', 'fuelRecords', 'maintenanceRecords']);

        // Calculate statistics
        $totalTrips = $vehicle->trips()->count();
        $totalNolon = $vehicle->trips()->sum('trip_cost');
        $totalFuel = $vehicle->fuelRecords()->sum('total_fuel_cost');
        $totalTolls = $vehicle->tollCards()->sum('amount');
        $totalFines = $vehicle->fines()->sum('amount');
        $totalMaintenance = $vehicle->maintenanceRecords()->sum('cost');
        
        $netProfit = $totalNolon - $totalFuel - $totalTolls - $totalFines - $totalMaintenance;

        // Recent trips
        $recentTrips = $vehicle->trips()->with('driver')->latest()->take(10)->get();

        // Recent maintenance
        $recentMaintenance = $vehicle->maintenanceRecords()->latest()->take(5)->get();

        return view('transport.vehicles.show', compact(
            'vehicle', 'totalTrips', 'totalNolon', 'totalFuel', 
            'totalTolls', 'totalFines', 'totalMaintenance', 'netProfit',
            'recentTrips', 'recentMaintenance'
        ));
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(Vehicle $vehicle)
    {
        $branches = Branch::all();
        return view('transport.vehicles.edit', compact('vehicle', 'branches'));
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:50|unique:vehicles,plate_number,' . $vehicle->id,
            'type' => 'required|string|max:100',
            'model' => 'nullable|string|max:50',
            'year' => 'nullable|integer|min:1900|max:2100',
            'chassis_number' => 'nullable|string|max:100',
            'load_capacity' => 'nullable|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'required|in:نشطة,صيانة,موقوفة',
            'current_km' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $vehicle->update($validated);

        return redirect()->route('transport.vehicles.show', $vehicle->id)
            ->with('success', 'تم تحديث بيانات السيارة بنجاح');
    }

    /**
     * Remove the specified vehicle from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        // Check if vehicle has trips
        if ($vehicle->trips()->count() > 0) {
            return redirect()->route('transport.vehicles.index')
                ->with('error', 'لا يمكن حذف السيارة لوجود رحلات مرتبطة بها');
        }

        $vehicle->delete();

        return redirect()->route('transport.vehicles.index')
            ->with('success', 'تم حذف السيارة بنجاح');
    }

    /**
     * Display vehicle expenses.
     */
    public function expenses(Request $request, Vehicle $vehicle)
    {
        $vehicle->load(['branch', 'fuelRecords', 'tollCards', 'fines', 'maintenanceRecords']);

        $fuelTotal = $vehicle->fuelRecords()->sum('total_fuel_cost');
        $tollsTotal = $vehicle->tollCards()->sum('amount');
        $finesTotal = $vehicle->fines()->sum('amount');
        $maintenanceTotal = $vehicle->maintenanceRecords()->sum('cost');
        
        $totalExpenses = $fuelTotal + $tollsTotal + $finesTotal + $maintenanceTotal;

        return view('transport.vehicles.expenses', compact(
            'vehicle', 'fuelTotal', 'tollsTotal', 'finesTotal', 
            'maintenanceTotal', 'totalExpenses'
        ));
    }

    /**
     * Update odometer reading.
     */
    public function updateOdometer(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'current_km' => 'required|integer|min:' . $vehicle->current_km,
        ]);

        $vehicle->update(['current_km' => $request->current_km]);

        return redirect()->back()->with('success', 'تم تحديث عداد المسافة بنجاح');
    }

    /**
     * Get vehicle statistics for AJAX.
     */
    public function stats(Vehicle $vehicle)
    {
        $totalTrips = $vehicle->trips()->count();
        $totalNolon = $vehicle->trips()->sum('trip_cost');
        $totalFuel = $vehicle->fuelRecords()->sum('total_fuel_cost');
        
        return response()->json([
            'total_trips' => $totalTrips,
            'total_nolon' => $totalNolon,
            'total_fuel' => $totalFuel,
            'current_km' => $vehicle->current_km,
        ]);
    }
}
