<?php

namespace App\Http\Controllers;

use App\Models\CafeOrder;
use App\Models\CafeOrderItem;
use App\Models\ProductRecipe;
use App\Models\Shift;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CafeReportController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Default to today
        $date = request('date', now()->format('Y-m-d'));
        
        $orders = CafeOrder::where('branch_id', $branchId)
            ->whereDate('created_at', $date)
            ->where('status', '!=', 'cancelled')
            ->with(['table', 'user'])
            ->get();

        $totalSales = $orders->where('payment_status', 'paid')->sum('total');
        $totalOrders = $orders->count();
        $averageOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        // Top products
        $topProducts = CafeOrderItem::whereHas('order', function ($query) use ($branchId, $date) {
                $query->where('branch_id', $branchId)
                    ->whereDate('created_at', $date)
                    ->where('payment_status', 'paid');
            })
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(total_price) as total_sales')
            ->groupBy('product_id')
            ->orderBy('total_sales', 'desc')
            ->limit(10)
            ->with('product')
            ->get();

        return view('cafe.reports.index', compact('orders', 'totalSales', 'totalOrders', 'averageOrder', 'topProducts', 'date'));
    }

    public function salesByHour(Request $request)
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $date = $request->date ?? now()->format('Y-m-d');

        $salesByHour = CafeOrder::where('branch_id', $branchId)
            ->whereDate('created_at', $date)
            ->where('payment_status', 'paid')
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as orders, SUM(total) as sales')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return response()->json($salesByHour);
    }

    public function ingredientConsumption(Request $request)
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $date = $request->date ?? now()->format('Y-m-d');
        $startDate = $request->start_date ?? $date;
        $endDate = $request->end_date ?? $date;

        // Get all sold items
        $soldItems = CafeOrderItem::whereHas('order', function ($query) use ($branchId, $startDate, $endDate) {
                $query->where('branch_id', $branchId)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->where('payment_status', 'paid');
            })
            ->get()
            ->groupBy('product_id');

        $consumption = [];
        
        foreach ($soldItems as $productId => $items) {
            $totalQty = $items->sum('quantity');
            
            // Get recipe for this product
            $recipes = ProductRecipe::where('product_id', $productId)->get();
            
            foreach ($recipes as $recipe) {
                $ingredientId = $recipe->ingredient_id;
                $consumedQty = $recipe->quantity * $totalQty;
                
                if (isset($consumption[$ingredientId])) {
                    $consumption[$ingredientId]['quantity'] += $consumedQty;
                    $consumption[$ingredientId]['cost'] += $consumedQty * $recipe->cost;
                } else {
                    $ingredient = Inventory::find($ingredientId);
                    $consumption[$ingredientId] = [
                        'ingredient' => $ingredient,
                        'quantity' => $consumedQty,
                        'cost' => $consumedQty * $recipe->cost,
                    ];
                }
            }
        }

        return view('cafe.reports.ingredients', compact('consumption', 'startDate', 'endDate'));
    }

    public function profitReport(Request $request)
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $date = $request->date ?? now()->format('Y-m-d');

        // Get all paid orders
        $orders = CafeOrder::where('branch_id', $branchId)
            ->whereDate('created_at', $date)
            ->where('payment_status', 'paid')
            ->with(['items.product'])
            ->get();

        $totalRevenue = $orders->sum('total');
        $totalCost = 0;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $recipeCost = ProductRecipe::calculateRecipeCost($item->product_id);
                $totalCost += $recipeCost * $item->quantity;
            }
        }

        $profit = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? ($profit / $totalRevenue) * 100 : 0;

        return view('cafe.reports.profit', compact('orders', 'totalRevenue', 'totalCost', 'profit', 'profitMargin', 'date'));
    }

    public function cashierPerformance(Request $request)
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $date = $request->date ?? now()->format('Y-m-d');

        $performance = CafeOrder::where('branch_id', $branchId)
            ->whereDate('created_at', $date)
            ->where('payment_status', 'paid')
            ->selectRaw('user_id, COUNT(*) as orders, SUM(total) as sales')
            ->groupBy('user_id')
            ->with('user')
            ->get();

        return view('cafe.reports.cashier', compact('performance', 'date'));
    }

    public function shiftReport($shiftId)
    {
        $shift = Shift::with(['user', 'orders', 'expenses'])->findOrFail($shiftId);
        $shift->calculateTotals();

        return view('cafe.reports.shift', compact('shift'));
    }

    public function export(Request $request)
    {
        return redirect()->back()->with('info', 'سيتم توفير تصدير التقارير قريباً');
    }
}
