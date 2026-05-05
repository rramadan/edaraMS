<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\FuelRecord;
use App\Models\TollCard;
use App\Models\Fine;
use App\Models\TripExpense;
use App\Models\DriverCustody;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DriverAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = Driver::with('branch');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $drivers = $query->paginate(15);

        return view('transport.driver-accounts.index', compact('drivers'));
    }

    public function show(Request $request, Driver $driver)
    {
        $query = Trip::where('driver_id', $driver->id)
            ->with(['vehicle', 'driver', 'fuelRecords', 'tollCards', 'fines', 'tripExpenses']);

        if ($request->date_from) {
            $query->where('start_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->where('start_date', '<=', $request->date_to);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $trips = $query->orderBy('start_date', 'desc')->get();

        $tripsData = $trips->map(function ($trip) {
            $totalFuel = $trip->fuelRecords->sum('total_fuel_cost');
            $totalTolls = $trip->tollCards->sum('amount');
            $totalFines = $trip->fines->sum('amount');
            $totalTripExpenses = $trip->tripExpenses->sum('amount');
            $totalExpenses = $totalFuel + $totalTolls + $totalFines + $totalTripExpenses;
            $netProfit = $trip->trip_cost - $totalExpenses;
            
            $driverShare = 0;
            if ($trip->driver && $trip->driver->commission_rate > 0) {
                $nolonAfterFuel = $trip->trip_cost - $totalFuel;
                $commissionRate = $trip->driver->commission_rate;
                $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
                $driverShare = $nolonAfterFuel * $rate;
            }

            return [
                'trip' => $trip,
                'fuel' => $totalFuel,
                'tolls' => $totalTolls,
                'fines' => $totalFines,
                'other_expenses' => $totalTripExpenses,
                'total_expenses' => $totalExpenses,
                'net_profit' => $netProfit,
                'driver_share' => $driverShare,
                'net_driver_share' => $trip->net_driver_share,
            ];
        });

        $totalNolon = $trips->sum('trip_cost');
        $totalFuel = $tripsData->sum('fuel');
        $totalTolls = $tripsData->sum('tolls');
        $totalFines = $tripsData->sum('fines');
        $totalOtherExpenses = $tripsData->sum('other_expenses');
        $totalExpenses = $tripsData->sum('total_expenses');
        $totalNetProfit = $tripsData->sum('net_profit');
        $totalDriverShare = $tripsData->sum('driver_share');
        $totalNetDriverShare = $tripsData->sum('net_driver_share');

        $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::create(1970, 1, 1);
        $dateTo = $request->date_to ? Carbon::parse($request->date_to) : Carbon::create(2099, 12, 31);
        
        $totalReceived = DriverCustody::where('driver_id', $driver->id)
            ->where('type', 'استلام')
            ->whereBetween('custody_date', [$dateFrom, $dateTo])
            ->sum('amount');

        $salary = $driver->salary ?? 0;
        $totalReceived = min($totalReceived, $salary);
        $remainingBalance = $salary - $totalReceived;

        return view('transport.driver-accounts.show', compact(
            'driver', 'tripsData', 
            'totalNolon', 'totalFuel', 'totalTolls', 'totalFines',
            'totalOtherExpenses', 'totalExpenses', 'totalNetProfit',
            'totalDriverShare', 'totalNetDriverShare', 'totalReceived', 'remainingBalance', 'salary'
        ));
    }

    public function settlements(Request $request, Driver $driver)
    {
        $custodies = DriverCustody::where('driver_id', $driver->id)
            ->orderBy('custody_date', 'desc')
            ->paginate(20);

        $totalReceived = DriverCustody::where('driver_id', $driver->id)
            ->where('type', 'استلام')
            ->sum('amount');

        $totalSpent = DriverCustody::where('driver_id', $driver->id)
            ->where('type', 'تسوية')
            ->sum('amount');

        $balance = $totalReceived - $totalSpent;

        return view('transport.driver-accounts.settlements', compact(
            'driver', 'custodies', 'totalReceived', 'totalSpent', 'balance'
        ));
    }

    public function receiveShow(Request $request, Driver $driver)
    {
        $query = Trip::where('driver_id', $driver->id)
            ->with(['vehicle', 'fuelRecords', 'tollCards', 'fines', 'tripExpenses']);

        if ($request->date_from) {
            $query->where('start_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->where('start_date', '<=', $request->date_to);
        }

        $trips = $query->orderBy('start_date', 'desc')->get();

        $totalDriverShare = 0;
        $totalNetDriverShare = 0;
        
        foreach ($trips as $trip) {
            $totalFuel = $trip->fuelRecords->sum('total_fuel_cost');
            $totalTolls = $trip->tollCards->sum('amount');
            $totalFines = $trip->fines->sum('amount');
            $totalTripExpenses = $trip->tripExpenses->sum('amount');
            $totalExpenses = $totalFuel + $totalTolls + $totalFines + $totalTripExpenses;
            
            $driverShare = 0;
            if ($trip->driver && $trip->driver->commission_rate > 0) {
                $nolonAfterFuel = $trip->trip_cost - $totalFuel;
                $commissionRate = $trip->driver->commission_rate;
                $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
                $driverShare = $nolonAfterFuel * $rate;
            }
            $totalDriverShare += $driverShare;
            $totalNetDriverShare += $trip->net_driver_share ?? 0;
        }

        $receiptsQuery = DriverCustody::where('driver_id', $driver->id)
            ->where('type', 'استلام');

        if ($request->date_from) {
            $receiptsQuery->where('custody_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $receiptsQuery->where('custody_date', '<=', $request->date_to);
        }

        $receipts = $receiptsQuery->orderBy('custody_date', 'desc')->get();
        $totalReceived = $receipts->sum('amount');

        $salary = $driver->salary ?? 0;
        $totalReceived = min($totalReceived, $salary);
        $remainingBalance = $salary - $totalReceived;

        return view('transport.driver-accounts.receive', compact(
            'driver', 'trips', 'receipts',
            'totalDriverShare', 'totalNetDriverShare', 'totalReceived', 'remainingBalance', 'salary'
        ));
    }

    public function receive(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $salary = $driver->salary ?? 0;

        // Validate that the amount doesn't exceed the salary (not remaining balance)
        if ($validated['amount'] > $salary) {
            return redirect()->back()
                ->with('error', 'المبلغ المستلم (' . number_format($validated['amount'], 2) . ') أكبر من الراتب الكلي (' . number_format($salary, 2) . ')')
                ->withInput();
        }

        // Calculate remaining balance after adding new receipt
        $remainingBalance = $salary - $validated['amount'];

        // Create the receipt record
        DriverCustody::create([
            'driver_id' => $driver->id,
            'amount' => $validated['amount'],
            'type' => 'استلام',
            'description' => $validated['notes'] ?? 'استلام مستحقات',
            'custody_date' => $validated['payment_date'],
            'remaining_amount' => max(0, $remainingBalance),
            'status' => 'مغلق',
        ]);

        // Update driver's salary by subtracting the received amount
        $driver->salary = max(0, $remainingBalance);
        $driver->save();

        return redirect()->back()->with('success', 'تم تسجيل الاستلام بنجاح');
    }

    public function payment(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $salary = $driver->salary ?? 0;

        // Validate that the amount doesn't exceed the salary
        if ($validated['amount'] > $salary) {
            return redirect()->back()
                ->with('error', 'المبلغ المستلم أكبر من الراتب')
                ->withInput();
        }

        $remainingBalance = $salary - $validated['amount'];

        DriverCustody::create([
            'driver_id' => $driver->id,
            'amount' => $validated['amount'],
            'type' => 'استلام',
            'description' => $validated['notes'] ?? 'استلام مستحقات',
            'custody_date' => $validated['payment_date'],
            'remaining_amount' => max(0, $remainingBalance),
            'status' => 'مغلق',
        ]);

        // Update driver's salary
        $driver->salary = max(0, $remainingBalance);
        $driver->save();

        return redirect()->back()->with('success', 'تم تسجيل الاستلام بنجاح');
    }

    public function giveCustody(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'custody_date' => 'required|date',
        ]);

        $validated['driver_id'] = $driver->id;
        $validated['type'] = 'استلام';
        $validated['remaining_amount'] = $validated['amount'];
        $validated['status'] = 'مفتوح';

        DriverCustody::create($validated);

        return redirect()->back()->with('success', 'تم تسجيل العهدة بنجاح');
    }

    public function settleCustody(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'custody_date' => 'required|date',
        ]);

        $activeCustody = DriverCustody::where('driver_id', $driver->id)
            ->where('status', 'مفتوح')
            ->orderBy('custody_date', 'desc')
            ->first();

        if (!$activeCustody) {
            return redirect()->back()->with('error', 'لا توجد عهدة مفتوحة لهذا السائق');
        }

        if ($validated['amount'] > $activeCustody->remaining_amount) {
            return redirect()->back()->with('error', 'مبلغ التسوية أكبر من العهدة المتبقية');
        }

        $settlement = DriverCustody::create([
            'driver_id' => $driver->id,
            'trip_id' => $request->trip_id ?? null,
            'amount' => $validated['amount'],
            'type' => 'تسوية',
            'description' => $validated['description'] ?? 'تسوية عهدة',
            'custody_date' => $validated['custody_date'],
            'remaining_amount' => $activeCustody->remaining_amount - $validated['amount'],
            'status' => ($activeCustody->remaining_amount - $validated['amount']) <= 0 ? 'مغلق' : 'مفتوح',
        ]);

        if ($settlement->remaining_amount <= 0) {
            $activeCustody->update([
                'remaining_amount' => 0,
                'status' => 'مغلق'
            ]);
        }

        return redirect()->back()->with('success', 'تم تسوية العهدة بنجاح');
    }

    public function print(Request $request, Driver $driver)
    {
        $trips = Trip::where('driver_id', $driver->id)
            ->with(['vehicle', 'fuelRecords', 'tollCards', 'fines', 'tripExpenses'])
            ->orderBy('start_date', 'desc')
            ->get();

        $tripsData = $trips->map(function ($trip) {
            $totalFuel = $trip->fuelRecords->sum('total_fuel_cost');
            $totalTolls = $trip->tollCards->sum('amount');
            $totalFines = $trip->fines->sum('amount');
            $totalTripExpenses = $trip->tripExpenses->sum('amount');
            $totalExpenses = $totalFuel + $totalTolls + $totalFines + $totalTripExpenses;
            $netProfit = $trip->trip_cost - $totalExpenses;
            
            $driverShare = 0;
            if ($trip->driver && $trip->driver->commission_rate > 0) {
                $nolonAfterFuel = $trip->trip_cost - $totalFuel;
                $commissionRate = $trip->driver->commission_rate;
                $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
                $driverShare = $nolonAfterFuel * $rate;
            }

            return [
                'trip' => $trip,
                'fuel' => $totalFuel,
                'tolls' => $totalTolls,
                'fines' => $totalFines,
                'other_expenses' => $totalTripExpenses,
                'total_expenses' => $totalExpenses,
                'net_profit' => $netProfit,
                'driver_share' => $driverShare,
            ];
        });

        $totalNolon = $trips->sum('trip_cost');
        $totalExpenses = $tripsData->sum('total_expenses');
        $totalNetProfit = $tripsData->sum('net_profit');
        $totalDriverShare = $tripsData->sum('driver_share');

        return view('transport.driver-accounts.print', compact(
            'driver', 'tripsData', 
            'totalNolon', 'totalExpenses', 'totalNetProfit', 'totalDriverShare'
        ));
    }

    public function balance(Driver $driver)
    {
        $totalNolon = $driver->trips()->sum('trip_cost');
        
        $totalFuel = 0;
        $totalTolls = 0;
        $totalFines = 0;
        
        foreach ($driver->trips as $trip) {
            $totalFuel += $trip->fuelRecords()->sum('total_fuel_cost');
            $totalTolls += $trip->tollCards()->sum('amount');
            $totalFines += $trip->fines()->sum('amount');
        }
        
        $totalExpenses = $totalFuel + $totalTolls + $totalFines;
        $totalNetProfit = $totalNolon - $totalExpenses;
        
        $driverShare = 0;
        if ($driver->commission_rate > 0) {
            $nolonAfterFuel = $totalNolon - $totalFuel;
            $commissionRate = $driver->commission_rate;
            $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
            $driverShare = $nolonAfterFuel * $rate;
        }
        
        $totalReceived = DriverCustody::where('driver_id', $driver->id)
            ->where('type', 'استلام')
            ->sum('amount');
        
        $salary = $driver->salary ?? 0;
        $totalReceived = min($totalReceived, $salary);
        $remainingBalance = $salary - $totalReceived;

        return response()->json([
            'driver' => $driver,
            'salary' => $salary,
            'total_nolon' => $totalNolon,
            'fuel' => $totalFuel,
            'tolls' => $totalTolls,
            'fines' => $totalFines,
            'total_expenses' => $totalExpenses,
            'net_profit' => $totalNetProfit,
            'commission_rate' => $driver->commission_rate,
            'driver_share' => $driverShare,
            'total_received' => $totalReceived,
            'remaining_balance' => $remainingBalance,
        ]);
    }
}
