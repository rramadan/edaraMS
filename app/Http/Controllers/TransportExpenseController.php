<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\FuelRecord;
use App\Models\TollCard;
use App\Models\Fine;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;

class TransportExpenseController extends Controller
{
    // ========== Fuel Records ==========
    
    /**
     * Display fuel records
     */
    public function fuelIndex(Request $request)
    {
        $query = FuelRecord::with(['vehicle', 'trip']);
        
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }
        
        if ($request->date_from) {
            $query->where('fuel_date', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->where('fuel_date', '<=', $request->date_to);
        }
        
        $fuelRecords = $query->orderBy('fuel_date', 'desc')->paginate(20);
        $vehicles = Vehicle::all();
        
        return view('transport.expenses.fuel.index', compact('fuelRecords', 'vehicles'));
    }

    /**
     * Show form for adding fuel record
     */
    public function fuelCreate()
    {
        $vehicles = Vehicle::all();
        return view('transport.expenses.fuel.create', compact('vehicles'));
    }

    /**
     * Store fuel record
     */
    public function fuelStore(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'trip_id' => 'nullable|exists:trips,id',
            'liters' => 'required|numeric',
            'price_per_liter' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'kilometer_reading' => 'required|numeric',
            'fuel_station' => 'nullable',
            'fuel_date' => 'required|date',
            'notes' => 'nullable',
        ]);

        $validated['user_id'] = auth()->id();
        
        FuelRecord::create($validated);
        
        return redirect()->route('transport.expenses.fuel.index')->with('success', 'تم تسجيل الوقود بنجاح');
    }

    /**
     * Delete fuel record
     */
    public function fuelDestroy(FuelRecord $fuelRecord)
    {
        $fuelRecord->delete();
        
        return redirect()->route('transport.expenses.fuel.index')->with('success', 'تم حذف سجل الوقود بنجاح');
    }

    // ========== Toll Cards ==========
    
    /**
     * Display toll card records
     */
    public function tollIndex(Request $request)
    {
        $query = TollCard::with(['vehicle', 'trip']);
        
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }
        
        if ($request->date_from) {
            $query->where('transaction_date', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->where('transaction_date', '<=', $request->date_to);
        }
        
        $tollCards = $query->orderBy('transaction_date', 'desc')->paginate(20);
        $vehicles = Vehicle::all();
        
        return view('transport.expenses.tolls.index', compact('tollCards', 'vehicles'));
    }

    /**
     * Show form for adding toll card
     */
    public function tollCreate()
    {
        $vehicles = Vehicle::all();
        return view('transport.expenses.tolls.create', compact('vehicles'));
    }

    /**
     * Store toll card
     */
    public function tollStore(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'trip_id' => 'nullable|exists:trips,id',
            'location' => 'required',
            'amount' => 'required|numeric',
            'transaction_date' => 'required|date',
            'image' => 'nullable|image|max:2048',
            'notes' => 'nullable',
        ]);

        $validated['user_id'] = auth()->id();
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('toll_images', 'public');
        }
        
        TollCard::create($validated);
        
        return redirect()->route('transport.expenses.tolls.index')->with('success', 'تم تسجيل الكارتة بنجاح');
    }

    /**
     * Delete toll card
     */
    public function tollDestroy(TollCard $tollCard)
    {
        $tollCard->delete();
        
        return redirect()->route('transport.expenses.tolls.index')->with('success', 'تم حذف سجل الكارتة بنجاح');
    }

    // ========== Fines ==========
    
    /**
     * Display fines
     */
    public function fineIndex(Request $request)
    {
        $query = Fine::with(['vehicle', 'driver']);
        
        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }
        
        if ($request->driver_id) {
            $query->where('driver_id', $request->driver_id);
        }
        
        if ($request->is_paid !== null) {
            $query->where('is_paid', $request->is_paid);
        }
        
        if ($request->date_from) {
            $query->where('fine_date', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->where('fine_date', '<=', $request->date_to);
        }
        
        $fines = $query->orderBy('fine_date', 'desc')->paginate(20);
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        
        return view('transport.expenses.fines.index', compact('fines', 'vehicles', 'drivers'));
    }

    /**
     * Show form for adding fine
     */
    public function fineCreate()
    {
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        return view('transport.expenses.fines.create', compact('vehicles', 'drivers'));
    }

    /**
     * Store fine
     */
    public function fineStore(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'fine_number' => 'nullable',
            'fine_type' => 'required',
            'amount' => 'required|numeric',
            'fine_date' => 'required|date',
            'is_paid' => 'boolean',
            'image' => 'nullable|image|max:2048',
            'notes' => 'nullable',
        ]);

        $validated['user_id'] = auth()->id();
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('fine_images', 'public');
        }
        
        Fine::create($validated);
        
        return redirect()->route('transport.expenses.fines.index')->with('success', 'تم تسجيل الغرامة بنجاح');
    }

    /**
     * Delete fine
     */
    public function fineDestroy(Fine $fine)
    {
        $fine->delete();
        
        return redirect()->route('transport.expenses.fines.index')->with('success', 'تم حذف الغرامة بنجاح');
    }

    /**
     * Show confirmation page for paying fine
     */
    public function finePayShow(Fine $fine)
    {
        return view('transport.expenses.fines.pay', compact('fine'));
    }

    /**
     * Mark fine as paid
     */
    public function finePay(Fine $fine)
    {
        $fine->markAsPaid();
        
        return redirect()->route('transport.expenses.fines.index')->with('success', 'تم تسجيل سداد الغرامة');
    }

    // ========== Maintenance Records ==========
    
    /**
     * Display maintenance records
     */
    public function maintenanceIndex(Request $request)
    {
        $query = MaintenanceRecord::with(['vehicle']);
        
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
        
        $maintenanceRecords = $query->orderBy('maintenance_date', 'desc')->paginate(20);
        $vehicles = Vehicle::all();
        
        return view('transport.expenses.maintenance.index', compact('maintenanceRecords', 'vehicles'));
    }

    /**
     * Show form for adding maintenance record
     */
    public function maintenanceCreate()
    {
        $vehicles = Vehicle::all();
        return view('transport.expenses.maintenance.create', compact('vehicles'));
    }

    /**
     * Store maintenance record
     */
    public function maintenanceStore(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required',
            'description' => 'required',
            'cost' => 'required|numeric',
            'kilometer_reading' => 'required|numeric',
            'maintenance_date' => 'required|date',
            'next_maintenance_date' => 'nullable|date',
            'next_maintenance_km' => 'nullable|integer',
            'garage_name' => 'nullable',
            'notes' => 'nullable',
        ]);

        $validated['user_id'] = auth()->id();
        
        MaintenanceRecord::create($validated);
        
        return redirect()->route('transport.expenses.maintenance.index')->with('success', 'تم تسجيل الصيانة بنجاح');
    }

    /**
     * Delete maintenance record
     */
    public function maintenanceDestroy(MaintenanceRecord $maintenanceRecord)
    {
        $maintenanceRecord->delete();
        
        return redirect()->route('transport.expenses.maintenance.index')->with('success', 'تم حذف سجل الصيانة بنجاح');
    }
}
