<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Branch;
use App\Models\FuelRecord;
use App\Models\TollCard;
use App\Models\Fine;
use App\Models\MaintenanceRecord;
use App\Models\TripExpense;
use App\Models\DriverCustody;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TripController extends Controller
{
    /**
     * Display a listing of the trips.
     */
    public function index(Request $request)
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

        $trips = $query->orderBy('start_date', 'desc')->paginate(15);
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        $branches = Branch::all();

        return view('transport.trips.index', compact('trips', 'vehicles', 'drivers', 'branches'));
    }

    /**
     * Show the form for creating a new trip.
     */
    public function create()
    {
        $vehicles = Vehicle::where('status', 'نشطة')->get();
        $drivers = Driver::where('status', 'نشط')->get();
        $branches = Branch::all();
        
        return view('transport.trips.create', compact('vehicles', 'drivers', 'branches'));
    }

    /**
     * Store a newly created trip in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'branch_id' => 'nullable|exists:branches,id',
            'customer_id' => 'nullable|exists:customers,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_point' => 'nullable|string|max:200',
            'destination' => 'nullable|string|max:200',
            'distance_km' => 'nullable|numeric|min:0',
            'payload' => 'nullable|numeric|min:0',
            'trip_cost' => 'required|numeric|min:0',
            'cost_type' => 'nullable|in:ثابت,كيلومتر,حمولة,اتفاق',
            'status' => 'nullable|in:قيد التنفيذ,مكتملة,ملغاة',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        // Set default status
        if (!isset($validated['status'])) {
            $validated['status'] = 'قيد التنفيذ';
        }

        // Set advance amount from custody
        $validated['advance_amount'] = $request->custody_amount ?? 0;
        $validated['settlement_status'] = 'مفتوح';

        $trip = Trip::create($validated);

        // If there's initial fuel record, create it
        if ($request->initial_fuel_amount > 0) {
            FuelRecord::create([
                'vehicle_id' => $validated['vehicle_id'],
                'trip_id' => $trip->id,
                'fuel_quantity' => $request->initial_fuel_quantity,
                'fuel_price_per_liter' => $request->initial_fuel_price,
                'total_fuel_cost' => $request->initial_fuel_amount,
                'odometer_reading' => $request->initial_odometer,
                'fuel_station' => $request->initial_fuel_station,
                'fuel_date' => $request->initial_fuel_date ?? now(),
            ]);
        }

        return redirect()->route('transport.trips.show', $trip->id)
            ->with('success', 'تم إنشاء الرحلة بنجاح');
    }

    /**
     * Display the specified trip.
     */
    public function show(Trip $trip)
    {
        $trip->load(['vehicle', 'driver', 'branch', 'fuelRecords', 'tollCards', 'fines', 'tripExpenses', 'driverCustodies']);

        // Calculate trip expenses
        $totalFuel = $trip->fuelRecords()->sum('total_fuel_cost');
        $totalTolls = $trip->tollCards()->sum('amount');
        $totalFines = $trip->fines()->sum('amount');
        $totalTripExpenses = $trip->tripExpenses()->sum('amount');
        $totalExpenses = $totalFuel + $totalTolls + $totalFines + $totalTripExpenses;
        
        // Net trip profit
        $netProfit = $trip->trip_cost - $totalExpenses;
        
        // Driver's share: (Total Nolon - Total Fuel) × Driver Percentage
        // Handle both formats: if rate >= 1 (like 10), divide by 100; if < 1 (like 0.10), use as is
        $driverShare = 0;
        if ($trip->driver && $trip->driver->commission_rate > 0) {
            $nolonAfterFuel = $trip->trip_cost - $totalFuel;
            $commissionRate = $trip->driver->commission_rate;
            // If commission_rate is >= 1 (like 10 for 10%), divide by 100
            // If commission_rate is < 1 (like 0.10 for 10%), use as is
            $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
            $driverShare = $nolonAfterFuel * $rate;
        }

        // Update vehicle odometer if end reading provided
        $vehicle = $trip->vehicle;

        return view('transport.trips.show', compact(
            'trip', 'totalFuel', 'totalTolls', 'totalFines', 
            'totalTripExpenses', 'totalExpenses', 'netProfit', 
            'driverShare', 'vehicle'
        ));
    }

    /**
     * Show the form for editing the specified trip.
     */
    public function edit(Trip $trip)
    {
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        $branches = Branch::all();
        
        return view('transport.trips.edit', compact('trip', 'vehicles', 'drivers', 'branches'));
    }

    /**
     * Update the specified trip in storage.
     */
    public function update(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'branch_id' => 'nullable|exists:branches,id',
            'customer_id' => 'nullable|exists:customers,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_point' => 'nullable|string|max:200',
            'destination' => 'nullable|string|max:200',
            'distance_km' => 'nullable|numeric|min:0',
            'payload' => 'nullable|numeric|min:0',
            'trip_cost' => 'required|numeric|min:0',
            'cost_type' => 'nullable|in:ثابت,كيلومتر,حمولة,اتفاق',
            'status' => 'nullable|in:قيد التنفيذ,مكتملة,ملغاة',
            'notes' => 'nullable|string',
        ]);

        $trip->update($validated);

        // Update vehicle odometer if end reading provided
        if ($request->end_odometer && $request->end_odometer > 0) {
            $vehicle = $trip->vehicle;
            $vehicle->update(['current_km' => $request->end_odometer]);
        }

        return redirect()->route('transport.trips.show', $trip->id)
            ->with('success', 'تم تحديث الرحلة بنجاح');
    }

    /**
     * Remove the specified trip from storage.
     */
    public function destroy(Trip $trip)
    {
        $trip->delete();

        return redirect()->route('transport.trips.index')
            ->with('success', 'تم حذف الرحلة بنجاح');
    }

    /**
     * Complete a trip and calculate final expenses.
     */
    public function complete(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'end_date' => 'required|date',
            'end_odometer' => 'nullable|integer|min:' . ($trip->vehicle->current_km ?? 0),
        ]);

        // Update trip status
        $trip->update([
            'status' => 'مكتملة',
            'end_date' => $validated['end_date'],
        ]);

        // Update vehicle odometer
        if ($validated['end_odometer']) {
            $trip->vehicle->update(['current_km' => $validated['end_odometer']]);
        }

        return redirect()->route('transport.trips.show', $trip->id)
            ->with('success', 'تم إنهاء الرحلة بنجاح');
    }

    /**
     * Add expense to trip.
     */
    public function addExpense(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'expense_type' => 'required|in:وقود,كارتة,غرامة,صيانة,مصروفات أخرى',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'expense_date' => 'required|date',
        ]);

        $validated['trip_id'] = $trip->id;
        $validated['user_id'] = Auth::id();

        TripExpense::create($validated);

        return redirect()->back()->with('success', 'تم إضافة المصروف بنجاح');
    }

    /**
     * Add fuel record to trip.
     */
    public function addFuel(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'fuel_quantity' => 'required|numeric|min:0',
            'fuel_price_per_liter' => 'required|numeric|min:0',
            'total_fuel_cost' => 'required|numeric|min:0',
            'odometer_reading' => 'nullable|integer|min:0',
            'fuel_station' => 'nullable|string',
            'fuel_date' => 'required|date',
        ]);

        $validated['trip_id'] = $trip->id;
        $validated['vehicle_id'] = $trip->vehicle_id;
        
        FuelRecord::create($validated);

        // Update vehicle odometer
        if ($validated['odometer_reading']) {
            $trip->vehicle->update(['current_km' => $validated['odometer_reading']]);
        }

        return redirect()->back()->with('success', 'تم تسجيل الوقود بنجاح');
    }

    /**
     * Add toll card to trip.
     */
    public function addToll(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'location' => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        $validated['trip_id'] = $trip->id;
        
        TollCard::create($validated);

        return redirect()->back()->with('success', 'تم تسجيل الكارتة بنجاح');
    }

    /**
     * Add fine to trip.
     */
    public function addFine(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'fine_number' => 'nullable|string',
            'fine_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'fine_date' => 'required|date',
            'is_paid' => 'boolean',
        ]);

        $validated['trip_id'] = $trip->id;
        $validated['vehicle_id'] = $trip->vehicle_id;
        $validated['driver_id'] = $trip->driver_id;
        
        Fine::create($validated);

        return redirect()->back()->with('success', 'تم تسجيل الغرامة بنجاح');
    }

    /**
     * Get trip calculation for driver account.
     */
    public function calculate(Trip $trip)
    {
        $trip->load(['vehicle', 'driver', 'fuelRecords', 'tollCards', 'fines', 'tripExpenses']);

        $totalNolon = $trip->trip_cost;
        $totalFuel = $trip->fuelRecords()->sum('total_fuel_cost');
        $totalTolls = $trip->tollCards()->sum('amount');
        $totalFines = $trip->fines()->sum('amount');
        $totalTripExpenses = $trip->tripExpenses()->sum('amount');
        $totalExpenses = $totalFuel + $totalTolls + $totalFines + $totalTripExpenses;
        
        $netProfit = $totalNolon - $totalExpenses;
        
        // Driver's share: (Total Nolon - Total Fuel) × Driver Percentage
        // Handle both formats: if rate >= 1 (like 10), divide by 100; if < 1 (like 0.10), use as is
        $driverShare = 0;
        if ($trip->driver && $trip->driver->commission_rate > 0) {
            $nolonAfterFuel = $totalNolon - $totalFuel;
            $commissionRate = $trip->driver->commission_rate;
            $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
            $driverShare = $nolonAfterFuel * $rate;
        }

        return response()->json([
            'trip' => $trip,
            'total_nolon' => $totalNolon,
            'fuel' => $totalFuel,
            'tolls' => $totalTolls,
            'fines' => $totalFines,
            'other_expenses' => $totalTripExpenses,
            'total_expenses' => $totalExpenses,
            'net_profit' => $netProfit,
            'commission_rate' => $trip->driver->commission_rate ?? 0,
            'driver_share' => $driverShare,
        ]);
    }

    /**
     * Add driver custody to a trip.
     */
    public function addCustody(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'custody_amount' => 'required|numeric|min:0',
            'custody_date' => 'required|date',
            'delivery_method' => 'nullable|in:كاش,تحويل,خزنة',
            'recipient_name' => 'nullable|string|max:200',
            'custody_notes' => 'nullable|string',
        ]);

        // Create custody record
        $custody = DriverCustody::create([
            'driver_id' => $trip->driver_id,
            'trip_id' => $trip->id,
            'amount' => $validated['custody_amount'],
            'type' => 'استلام',
            'description' => $validated['custody_notes'],
            'custody_date' => $validated['custody_date'],
            'remaining_amount' => $validated['custody_amount'],
            'status' => 'مفتوح',
            'user_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'تم تسجيل العهدة بنجاح');
    }

    /**
     * Add expense from driver custody.
     */
    public function addExpenseFromCustody(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'expense_type' => 'required|in:وقود,كارتة,غرامة,صيانة,مصروفات أخرى',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
            'custody_id' => 'required|exists:driver_custodies,id',
        ]);

        // Get the custody record
        $custody = DriverCustody::findOrFail($validated['custody_id']);

        // Check if expense exceeds remaining custody
        if ($validated['amount'] > $custody->remaining_amount) {
            return redirect()->back()
                ->with('error', 'المبلغ يتجاوز الرصيد المتبقي في العهدة');
        }

        // Create trip expense
        TripExpense::create([
            'trip_id' => $trip->id,
            'expense_type' => $validated['expense_type'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'expense_date' => $validated['expense_date'],
            'user_id' => Auth::id(),
        ]);

        // Update custody remaining amount
        $custody->remaining_amount = $custody->remaining_amount - $validated['amount'];
        
        // Close custody if fully spent
        if ($custody->remaining_amount <= 0) {
            $custody->remaining_amount = 0;
            $custody->status = 'مغلق';
        }
        $custody->save();

        return redirect()->back()->with('success', 'تم تسجيل المصروف من العهدة بنجاح');
    }

    /**
     * Settle driver custody after trip completion.
     */
    public function settleCustody(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'settlement_type' => 'required|in:تسوية,فائض,عجز',
            'settlement_amount' => 'required|numeric|min:0',
            'settlement_notes' => 'nullable|string',
        ]);

        // Get open custodies for this trip
        $custodies = DriverCustody::where('trip_id', $trip->id)
            ->where('status', 'مفتوح')
            ->get();

        if ($custodies->isEmpty()) {
            return redirect()->back()->with('error', 'لا توجد عهدة مفتوحة لتسويتها');
        }

        $totalCustody = $custodies->sum('amount');
        $totalExpenses = TripExpense::where('trip_id', $trip->id)->sum('amount');
        $remainingBalance = $totalCustody - $totalExpenses;

        // Create settlement record
        $settlement = DriverCustody::create([
            'driver_id' => $trip->driver_id,
            'trip_id' => $trip->id,
            'amount' => abs($validated['settlement_amount']),
            'type' => 'تسوية',
            'description' => $validated['settlement_notes'],
            'custody_date' => now(),
            'remaining_amount' => 0,
            'status' => 'مغلق',
            'user_id' => Auth::id(),
        ]);

        // Close all open custodies
        foreach ($custodies as $custody) {
            $custody->status = 'مغلق';
            $custody->remaining_amount = 0;
            $custody->save();
        }

        $message = '';
        switch ($validated['settlement_type']) {
            case 'فائض':
                $message = 'تم تسجيل الفائض وإرجاع المبلغ للسائق';
                break;
            case 'عجز':
                $message = 'تم تسجيل العجز على السائق';
                break;
            default:
                $message = 'تم تسوية العهدة بنجاح';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Get custody details for a trip (AJAX).
     */
    public function getCustodyDetails(Trip $trip)
    {
        $custodies = DriverCustody::where('trip_id', $trip->id)
            ->orderBy('custody_date', 'desc')
            ->get();

        $totalCustody = $custodies->sum('amount');
        $totalExpenses = TripExpense::where('trip_id', $trip->id)->sum('amount');
        $remainingBalance = $totalCustody - $totalExpenses;

        // Determine status
        if ($remainingBalance > 0) {
            $status = 'فائض';
        } elseif ($remainingBalance < 0) {
            $status = 'عجز';
        } else {
            $status = 'متساوية';
        }

        return response()->json([
            'custodies' => $custodies,
            'total_custody' => $totalCustody,
            'total_expenses' => $totalExpenses,
            'remaining_balance' => $remainingBalance,
            'status' => $status,
        ]);
    }

    /**
     * Settle trip and calculate driver account (تسوية الرحلة وحساب السائق)
     * This is the main settlement method after trip return
     */
    public function settleTrip(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'returned_amount' => 'required|numeric|min:0',
            'fuel_expense' => 'nullable|numeric|min:0',
            'toll_expense' => 'nullable|numeric|min:0',
            'fine_expense' => 'nullable|numeric|min:0',
            'maintenance_expense' => 'nullable|numeric|min:0',
            'settlement_notes' => 'nullable|string',
        ]);

        // Get advance amount (already saved when trip was created)
        $advanceAmount = $trip->advance_amount ?? 0;

        // Update trip with settlement data
        $trip->update([
            'returned_amount' => $validated['returned_amount'],
            'fuel_expense' => $validated['fuel_expense'] ?? 0,
            'toll_expense' => $validated['toll_expense'] ?? 0,
            'fine_expense' => $validated['fine_expense'] ?? 0,
            'maintenance_expense' => $validated['maintenance_expense'] ?? 0,
        ]);

        // Calculate settlement using the model's method
        $trip->calculateSettlement();
        $trip->save();

        // Close any open custodies
        $openCustodies = DriverCustody::where('trip_id', $trip->id)
            ->where('status', 'مفتوح')
            ->get();

        foreach ($openCustodies as $custody) {
            $custody->status = 'مغلق';
            $custody->remaining_amount = 0;
            $custody->save();
        }

        // Update driver's salary with net driver share
        if ($trip->driver && $trip->net_driver_share > 0) {
            $driver = Driver::find($trip->driver_id);
            if ($driver) {
                $driver->salary = ($driver->salary ?? 0) + $trip->net_driver_share;
                $driver->save();
            }
        }

        // Prepare message based on result
        if ($trip->settlement_result > 0) {
            $message = 'تم تسوية الرحلة بنجاح. يوجد مديونية على السائق قدرها ' . number_format($trip->driver_debt, 2);
        } elseif ($trip->settlement_result < 0) {
            $message = 'تم تسوية الرحلة بنجاح. لا يوجد مديونية على السائق';
        } else {
            $message = 'تم تسوية الرحلة بنجاح. الحساب متزن';
        }

        return redirect()->route('transport.trips.show', $trip->id)
            ->with('success', $message);
    }

    /**
     * Get settlement calculation preview (AJAX)
     */
    public function previewSettlement(Request $request, Trip $trip)
    {
        $returnedAmount = $request->returned_amount ?? 0;
        $fuelExpense = $request->fuel_expense ?? 0;
        $tollExpense = $request->toll_expense ?? 0;
        $fineExpense = $request->fine_expense ?? 0;
        $maintenanceExpense = $request->maintenance_expense ?? 0;

        // Calculate steps
        $step1Total = $trip->trip_cost + $trip->advance_amount;
        $step2AfterReturn = $step1Total - $returnedAmount;
        $totalExpenses = $fuelExpense + $tollExpense + $fineExpense + $maintenanceExpense;
        $step3Result = $step2AfterReturn - $totalExpenses;

        // Calculate driver share: (Total Nolon - Total Fuel) × Driver Percentage
        // Handle both formats: if rate >= 1 (like 10), divide by 100; if < 1 (like 0.10), use is
        $driverGrossShare = 0;
        if ($trip->driver && $trip->driver->commission_rate > 0) {
            $nolonAfterFuel = $trip->trip_cost - ($fuelExpense ?? 0);
            $commissionRate = $trip->driver->commission_rate;
            $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
            $driverGrossShare = $nolonAfterFuel * $rate;
        }

        // Calculate debt and net share
        $driverDebt = $step3Result > 0 ? $step3Result : 0;
        $netDriverShare = $driverGrossShare - $driverDebt;
        if ($netDriverShare < 0) {
            $netDriverShare = 0;
        }

        // Determine status
        if ($step3Result > 0) {
            $status = 'مديونية';
            $statusClass = 'danger';
        } elseif ($step3Result < 0) {
            $status = 'لا يوجد مديونية';
            $statusClass = 'success';
        } else {
            $status = 'متزن';
            $statusClass = 'primary';
        }

        return response()->json([
            'total_nolon' => $trip->trip_cost,
            'advance_amount' => $trip->advance_amount,
            'step1_total' => $step1Total,
            'returned_amount' => $returnedAmount,
            'step2_after_return' => $step2AfterReturn,
            'fuel_expense' => $fuelExpense,
            'toll_expense' => $tollExpense,
            'fine_expense' => $fineExpense,
            'maintenance_expense' => $maintenanceExpense,
            'total_expenses' => $totalExpenses,
            'settlement_result' => $step3Result,
            'commission_rate' => $trip->driver->commission_rate ?? 0,
            'driver_gross_share' => $driverGrossShare,
            'driver_debt' => $driverDebt,
            'net_driver_share' => $netDriverShare,
            'status' => $status,
            'status_class' => $statusClass,
        ]);
    }
}
