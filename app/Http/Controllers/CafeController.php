<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\CafeOrder;
use App\Models\CafeSetting;
use App\Models\Branch;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $tables = CafeTable::where('branch_id', $branchId)->get();
        $activeOrders = CafeOrder::where('branch_id', $branchId)
            ->whereIn('status', ['pending', 'preparing', 'ready', 'served'])
            ->with(['table', 'user'])
            ->latest()
            ->get();

        return view('cafe.index', compact('tables', 'activeOrders'));
    }

    public function settings()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $settings = CafeSetting::getSettings($branchId);
        
        return view('cafe.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $settings = CafeSetting::where('branch_id', $branchId)->first();
        
        if (!$settings) {
            $settings = new CafeSetting(['branch_id' => $branchId]);
        }

        // Get all data from request
        $data = $request->all();
        
        // Handle checkbox values manually (they're not sent when unchecked)
        $data['auto_print_kitchen'] = $request->has('auto_print_kitchen');
        $data['auto_print_bar'] = $request->has('auto_print_bar');
        
        // Fill and save
        $settings->fill($data);
        $settings->save();

        return redirect()->back()->with('success', 'تم حفظ الإعدادات بنجاح');
    }

    public function getTables(Request $request)
    {
        $branchId = $request->branch_id ?? session('branch_id', auth()->user()->branch_id ?? 1);
        $tables = CafeTable::where('branch_id', $branchId)
            ->with(['currentOrder.items.product'])
            ->get();

        return response()->json($tables);
    }

    public function getTable($id)
    {
        $table = CafeTable::with(['currentOrder.items.product', 'currentOrder.user'])
            ->findOrFail($id);

        return response()->json($table);
    }

    public function stats()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Get today's date
        $today = now()->toDateString();
        
        // Get today's orders stats
        $todayOrders = CafeOrder::where('branch_id', $branchId)
            ->whereDate('created_at', $today)
            ->get();
        
        $totalOrders = $todayOrders->count();
        $completedOrders = $todayOrders->where('status', 'completed')->count();
        $pendingOrders = $todayOrders->whereIn('status', ['pending', 'preparing'])->count();
        
        $totalSales = $todayOrders->where('status', 'completed')
            ->sum('total_amount');
        
        $totalTax = $todayOrders->where('status', 'completed')
            ->sum('tax_amount');
        
        $totalDiscount = $todayOrders->where('status', 'completed')
            ->sum('discount_amount');
        
        // Get active tables count
        $totalTables = CafeTable::where('branch_id', $branchId)->count();
        $occupiedTables = CafeTable::where('branch_id', $branchId)
            ->where('status', 'occupied')
            ->count();
        
        // Get recent orders
        $recentOrders = CafeOrder::where('branch_id', $branchId)
            ->whereIn('status', ['pending', 'preparing', 'ready', 'served'])
            ->with(['table', 'user'])
            ->latest()
            ->limit(10)
            ->get();
        
        return response()->json([
            'total_orders' => $totalOrders,
            'completed_orders' => $completedOrders,
            'pending_orders' => $pendingOrders,
            'total_sales' => $totalSales,
            'total_tax' => $totalTax,
            'total_discount' => $totalDiscount,
            'total_tables' => $totalTables,
            'occupied_tables' => $occupiedTables,
            'recent_orders' => $recentOrders,
        ]);
    }
}
