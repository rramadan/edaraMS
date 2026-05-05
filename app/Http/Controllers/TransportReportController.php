<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\FuelRecord;
use App\Models\TollCard;
use App\Models\Fine;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransportReportController extends Controller
{
    /**
     * Display transport dashboard
     */
    public function dashboard()
    {
        $totalVehicles = Vehicle::count();
        $activeVehicles = Vehicle::where('status', 'نشطة')->count();
        $vehiclesInMaintenance = Vehicle::where('status', 'صيانة')->count();
        
        $totalDrivers = Driver::count();
        $activeDrivers = Driver::where('status', 'نشط')->count();
        
        $totalTrips = Trip::count();
        $activeTrips = Trip::where('status', 'قيد التنفيذ')->count();
        
        // Monthly stats
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $monthlyNolon = Trip::whereBetween('start_date', [$startOfMonth, $endOfMonth])->sum('trip_cost');
        $monthlyFuel = FuelRecord::whereBetween('fuel_date', [$startOfMonth, $endOfMonth])->sum('total_fuel_cost');
        $monthlyTolls = TollCard::whereBetween('transaction_date', [$startOfMonth, $endOfMonth])->sum('amount');
        $monthlyFines = Fine::whereBetween('fine_date', [$startOfMonth, $endOfMonth])->sum('amount');
        $monthlyMaintenance = MaintenanceRecord::whereBetween('maintenance_date', [$startOfMonth, $endOfMonth])->sum('cost');
        
        $monthlyProfit = $monthlyNolon - $monthlyFuel - $monthlyTolls - $monthlyFines - $monthlyMaintenance;
        
        // Upcoming maintenance
        $upcomingMaintenance = MaintenanceRecord::with('vehicle')
            ->where('next_maintenance_date', '<=', Carbon::now()->addDays(30))
            ->where('next_maintenance_date', '>=', Carbon::now())
            ->get();
        
        // Expiring licenses
        $expiringLicenses = Driver::where('license_expiry_date', '<=', Carbon::now()->addDays(30))
            ->where('license_expiry_date', '>=', Carbon::now())
            ->get();
        
        return view('transport.dashboard', compact(
            'totalVehicles', 'activeVehicles', 'vehiclesInMaintenance',
            'totalDrivers', 'activeDrivers',
            'totalTrips', 'activeTrips',
            'monthlyNolon', 'monthlyFuel', 'monthlyTolls', 'monthlyFines', 'monthlyMaintenance', 'monthlyProfit',
            'upcomingMaintenance', 'expiringLicenses'
        ));
    }

    /**
     * Display vehicles report
     */
    public function vehiclesReport(Request $request)
    {
        $query = Vehicle::with('branch');
        
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $vehicles = $query->get();
        
        // Calculate profitability for each vehicle
        $vehicles->map(function ($vehicle) {
            $vehicle->totalTrips = $vehicle->totalTrips;
            $vehicle->totalNolon = $vehicle->trips()->sum('trip_cost');
            $vehicle->totalFuel = $vehicle->total_fuel_cost;
            $vehicle->totalTolls = $vehicle->tollCards()->sum('amount');
            $vehicle->totalFines = $vehicle->fines()->sum('amount');
            $vehicle->totalMaintenance = $vehicle->total_maintenance_cost;
            $vehicle->netProfit = $vehicle->net_profit;
            
            return $vehicle;
        });
        
        return view('transport.reports.vehicles', compact('vehicles'));
    }

    /**
     * Display drivers report
     */
    public function driversReport(Request $request)
    {
        $query = Driver::with('branch');
        
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $drivers = $query->get();
        
        // Calculate statistics for each driver
        $drivers->map(function ($driver) {
            $driver->totalTrips = $driver->totalTrips;
            $driver->totalNolon = $driver->totalEarnings;
            $driver->totalFines = $driver->totalFines;
            $driver->totalCustody = $driver->driverCustodies()->sum('amount');
            
            return $driver;
        });
        
        return view('transport.reports.drivers', compact('drivers'));
    }

    /**
     * Display trips report
     */
    public function tripsReport(Request $request)
    {
        $query = Trip::with(['vehicle', 'driver', 'branch']);
        
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }
        
        if ($request->driver_id) {
            $query->where('driver_id', $request->driver_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->date_from) {
            $query->where('start_date', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->where('start_date', '<=', $request->date_to);
        }
        
        $trips = $query->orderBy('start_date', 'desc')->get();
        
        $totalNolon = $trips->sum('trip_cost');
        $totalDistance = $trips->sum('distance_km');
        
        return view('transport.reports.trips', compact('trips', 'totalNolon', 'totalDistance'));
    }

    /**
     * Display financial report
     */
    public function financialReport(Request $request)
    {
        $dateFrom = $request->date_from ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $dateTo = $request->date_to ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $trips = Trip::whereBetween('start_date', [$dateFrom, $dateTo])->get();
        $fuelRecords = FuelRecord::whereBetween('fuel_date', [$dateFrom, $dateTo])->get();
        $tollCards = TollCard::whereBetween('transaction_date', [$dateFrom, $dateTo])->get();
        $fines = Fine::whereBetween('fine_date', [$dateFrom, $dateTo])->get();
        $maintenanceRecords = MaintenanceRecord::whereBetween('maintenance_date', [$dateFrom, $dateTo])->get();
        
        $totalNolon = $trips->sum('trip_cost');
        $totalFuel = $fuelRecords->sum('total_fuel_cost');
        $totalTolls = $tollCards->sum('amount');
        $totalFines = $fines->sum('amount');
        $totalMaintenance = $maintenanceRecords->sum('cost');
        
        $netProfit = $totalNolon - $totalFuel - $totalTolls - $totalFines - $totalMaintenance;
        
        // By vehicle
        $byVehicle = Vehicle::with(['trips' => function ($query) use ($dateFrom, $dateTo) {
            $query->whereBetween('start_date', [$dateFrom, $dateTo]);
        }])->get()->map(function ($vehicle) use ($dateFrom, $dateTo) {
            $trips = $vehicle->trips()->whereBetween('start_date', [$dateFrom, $dateTo])->get();
            
            return [
                'vehicle' => $vehicle,
                'trips_count' => $trips->count(),
                'nolon' => $trips->sum('trip_cost'),
                'fuel' => $vehicle->fuelRecords()->whereBetween('fuel_date', [$dateFrom, $dateTo])->sum('total_fuel_cost'),
                'tolls' => $vehicle->tollCards()->whereBetween('transaction_date', [$dateFrom, $dateTo])->sum('amount'),
                'fines' => $vehicle->fines()->whereBetween('fine_date', [$dateFrom, $dateTo])->sum('amount'),
                'maintenance' => $vehicle->maintenanceRecords()->whereBetween('maintenance_date', [$dateFrom, $dateTo])->sum('cost'),
            ];
        });
        
        return view('transport.reports.financial', compact(
            'dateFrom', 'dateTo',
            'totalNolon', 'totalFuel', 'totalTolls', 'totalFines', 'totalMaintenance', 'netProfit',
            'byVehicle'
        ));
    }

    /**
     * Display fuel consumption report
     */
    public function fuelReport(Request $request)
    {
        $query = FuelRecord::with('vehicle');
        
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }
        
        if ($request->date_from) {
            $query->where('fuel_date', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->where('fuel_date', '<=', $request->date_to);
        }
        
        $fuelRecords = $query->orderBy('fuel_date', 'desc')->get();
        
        $totalLiters = $fuelRecords->sum('liters');
        $totalAmount = $fuelRecords->sum('total_fuel_cost');
        
        // Average consumption per vehicle
        $byVehicle = $fuelRecords->groupBy('vehicle_id')->map(function ($records) {
            return [
                'vehicle' => $records->first()->vehicle,
                'total_liters' => $records->sum('liters'),
                'total_amount' => $records->sum('total_fuel_cost'),
                'avg_price_per_liter' => $records->avg('price_per_liter'),
                'fill_count' => $records->count(),
            ];
        })->values();
        
        return view('transport.reports.fuel', compact('fuelRecords', 'totalLiters', 'totalAmount', 'byVehicle'));
    }

    /**
     * Display maintenance report
     */
    public function maintenanceReport(Request $request)
    {
        $query = MaintenanceRecord::with('vehicle');
        
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }
        
        if ($request->maintenance_type) {
            $query->where('maintenance_type', $request->maintenance_type);
        }
        
        if ($request->date_from) {
            $query->where('maintenance_date', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->where('maintenance_date', '<=', $request->date_to);
        }
        
        $maintenanceRecords = $query->orderBy('maintenance_date', 'desc')->get();
        
        $totalCost = $maintenanceRecords->sum('cost');
        
        // By type
        $byType = $maintenanceRecords->groupBy('maintenance_type')->map(function ($records) {
            return [
                'type' => $records->first()->maintenance_type,
                'count' => $records->count(),
                'total_cost' => $records->sum('cost'),
            ];
        })->values();
        
        return view('transport.reports.maintenance', compact('maintenanceRecords', 'totalCost', 'byType'));
    }
}
