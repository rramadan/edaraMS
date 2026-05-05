<?php

namespace App\Http\Controllers;

use App\Models\CafeOrder;
use App\Models\CafeOrderItem;
use App\Models\KitchenPrintLog;
use App\Models\CafeSetting;
use Illuminate\Http\Request;

class CafeKitchenController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Get pending items for kitchen
        $kitchenItems = CafeOrderItem::whereHas('order', function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)
                    ->whereIn('status', ['pending', 'preparing']);
            })
            ->where('print_type', 'kitchen')
            ->whereIn('status', ['pending', 'preparing'])
            ->with(['order', 'order.table', 'product'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Get pending items for bar
        $barItems = CafeOrderItem::whereHas('order', function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)
                    ->whereIn('status', ['pending', 'preparing']);
            })
            ->where('print_type', 'bar')
            ->whereIn('status', ['pending', 'preparing'])
            ->with(['order', 'order.table', 'product'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('cafe.kitchen.index', compact('kitchenItems', 'barItems'));
    }

    public function updateItemStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,served',
        ]);

        $item = CafeOrderItem::findOrFail($id);
        $item->status = $request->status;
        $item->save();

        // Update order status if needed
        $order = $item->order;
        $allItems = $order->items;
        
        if ($allItems->every(fn($i) => $i->status === 'ready' || $i->status === 'served')) {
            $order->status = 'ready';
            $order->save();
        } elseif ($allItems->every(fn($i) => $i->status === 'served')) {
            $order->status = 'served';
            $order->save();
        }

        return response()->json(['success' => true, 'item' => $item]);
    }

    public function printItem($id)
    {
        $item = CafeOrderItem::with(['order', 'product'])->findOrFail($id);
        $order = $item->order;
        
        $settings = CafeSetting::getSettings($order->branch_id);
        
        // Determine printer
        $printerName = $item->print_type === 'kitchen' 
            ? $settings->kitchen_printer 
            : $settings->bar_printer;

        // Log the print
        KitchenPrintLog::logPrint(
            $order->id,
            $item->id,
            $item->print_type,
            $printerName,
            'success'
        );

        $item->print_status = 'printed';
        $item->save();

        return response()->json(['success' => true]);
    }

    public function refresh()
    {
        return redirect()->route('cafe.kitchen.index');
    }

    public function getPendingCount()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        $kitchenCount = CafeOrderItem::whereHas('order', function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)
                    ->whereIn('status', ['pending', 'preparing']);
            })
            ->where('print_type', 'kitchen')
            ->whereIn('status', ['pending', 'preparing'])
            ->count();

        $barCount = CafeOrderItem::whereHas('order', function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)
                    ->whereIn('status', ['pending', 'preparing']);
            })
            ->where('print_type', 'bar')
            ->whereIn('status', ['pending', 'preparing'])
            ->count();

        return response()->json([
            'kitchen' => $kitchenCount,
            'bar' => $barCount,
        ]);
    }
}
