<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\CafeOrder;
use App\Models\CafeOrderItem;
use App\Models\CafeSetting;
use App\Models\Inventory;
use App\Models\ProductRecipe;
use App\Models\Shift;
use App\Models\KitchenPrintLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CafePosController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Get products for POS
        $products = Inventory::where('branch_id', $branchId)
            ->where('is_active', true)
            ->with('category')
            ->get()
            ->groupBy('category_id');
        
        // Get categories
        $categories = \App\Models\Category::where('is_active', true)->get();
        
        // Get tables
        $tables = CafeTable::where('branch_id', $branchId)
            ->where('is_active', true)
            ->get();
        
        // Get settings
        $settings = CafeSetting::getSettings($branchId);
        
        // Get current shift
        $currentShift = Shift::getOpenShift($branchId, auth()->id());

        return view('cafe.pos', compact('products', 'categories', 'tables', 'settings', 'currentShift'));
    }

    public function createOrder(Request $request)
    {
        try {
            $request->validate([
                'table_id' => 'nullable|exists:cafe_tables,id',
                'order_type' => 'required|in:dine_in,take_away,delivery',
            ]);

            $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
            
            // Check for open shift - make it optional for now
            $currentShift = Shift::getOpenShift($branchId, auth()->id());
            $shiftId = $currentShift ? $currentShift->id : null;

            // Always create a new order - do not check for existing unpaid orders
            // Each "New Order" click should create a completely new order

            $order = CafeOrder::create([
                'branch_id' => $branchId,
                'table_id' => $request->table_id,
                'order_number' => CafeOrder::generateOrderNumber(),
                'order_type' => $request->order_type,
                'status' => 'pending',
                'user_id' => auth()->id(),
                'shift_id' => $shiftId,
                'subtotal' => 0,
                'total' => 0,
                'payment_status' => 'unpaid',
            ]);

            // Update table status if dine_in (only if no unpaid orders exist)
            if ($request->table_id) {
                $hasUnpaidOrders = CafeOrder::where('table_id', $request->table_id)
                    ->where('payment_status', 'unpaid')
                    ->where('status', '!=', 'cancelled')
                    ->where('id', '!=', $order->id)
                    ->exists();
                
                if (!$hasUnpaidOrders) {
                    CafeTable::where('id', $request->table_id)->update(['status' => 'occupied']);
                }
            }

            return response()->json($order);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:cafe_orders,id',
            'product_id' => 'required|exists:inventories,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $product = Inventory::findOrFail($request->product_id);
        $order = CafeOrder::findOrFail($request->order_id);

        // Check if item already exists in order
        $existingItem = CafeOrderItem::where('cafe_order_id', $order->id)
            ->where('product_id', $product->id)
            ->where('status', 'pending')
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $request->quantity;
            $existingItem->save();
            $item = $existingItem;
        } else {
            $item = CafeOrderItem::create([
                'cafe_order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'unit_price' => $product->selling_price,
                'notes' => $request->notes,
                'status' => 'pending',
            ]);
        }

        // Update order totals
        $this->updateOrderTotals($order);

        return response()->json($item);
    }

    public function updateItem(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $item = CafeOrderItem::findOrFail($id);
        $item->quantity = $request->quantity;
        $item->notes = $request->notes;
        $item->save();

        // Update order totals
        $this->updateOrderTotals($item->order);

        return response()->json($item);
    }

    public function removeItem($id)
    {
        $item = CafeOrderItem::findOrFail($id);
        $order = $item->order;
        $item->delete();

        // Update order totals
        $this->updateOrderTotals($order);

        return response()->json(['success' => true]);
    }

    public function updateOrder(Request $request, $id)
    {
        $order = CafeOrder::findOrFail($id);

        $request->validate([
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if ($request->has('discount_amount')) {
            $order->discount_amount = $request->discount_amount;
        }

        if ($request->has('notes')) {
            $order->notes = $request->notes;
        }

        $order->save();
        $this->updateOrderTotals($order);

        return response()->json($order);
    }

    public function processPayment(Request $request, $id)
    {
        try {
            $request->validate([
                'payment_method' => 'required|in:cash,visa,wallet',
                'amount_paid' => 'required|numeric|min:0',
            ]);

            $order = CafeOrder::with('items')->findOrFail($id);
            
            // Calculate totals
            $this->updateOrderTotals($order);

            $amountPaid = (float) $request->amount_paid;
            $total = (float) $order->total;

            if ($amountPaid >= $total) {
                $order->payment_method = $request->payment_method;
                $order->payment_status = 'paid';
                $order->status = 'completed';
                $order->save();

                // Deduct ingredients from inventory
                try {
                    $this->deductIngredients($order);
                } catch (\Exception $e) {
                    \Log::error('Deduct ingredients error: ' . $e->getMessage());
                }

                // Free up the table
                if ($order->table_id) {
                    CafeTable::where('id', $order->table_id)->update(['status' => 'empty']);
                }

                // Update shift totals
                if ($order->shift_id) {
                    $shift = Shift::find($order->shift_id);
                    if ($shift) {
                        $shift->total_sales += $order->total;
                        $shift->save();
                    }
                }

                return response()->json([
                    'success' => true,
                    'order' => $order,
                    'change' => $amountPaid - $total,
                ]);
            } else {
                $order->payment_method = $request->payment_method;
                $order->payment_status = 'partial';
                $order->save();

                return response()->json([
                    'success' => false,
                    'message' => 'المبلغ المدفوع أقل من الإجمالي',
                    'remaining' => $total - $amountPaid,
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }

    public function cancelOrder($id)
    {
        $order = CafeOrder::findOrFail($id);
        $order->status = 'cancelled';
        $order->save();

        // Free up the table
        if ($order->table_id) {
            CafeTable::where('id', $order->table_id)->update(['status' => 'empty']);
        }

        return response()->json(['success' => true]);
    }

    public function getOrder($id)
    {
        $order = CafeOrder::with(['items.product', 'table', 'user'])
            ->findOrFail($id);

        return response()->json($order);
    }

    public function printKitchen($orderId)
    {
        $order = CafeOrder::with(['items.product', 'table', 'user'])
            ->findOrFail($orderId);

        $kitchenItems = $order->items()
            ->where('print_type', 'kitchen')
            ->where('print_status', 'not_printed')
            ->get();

        foreach ($kitchenItems as $item) {
            // Log print
            KitchenPrintLog::logPrint(
                $order->id,
                $item->id,
                'kitchen',
                'Kitchen Printer',
                'success'
            );

            $item->print_status = 'printed';
            $item->save();
        }

        return response()->json(['success' => true, 'count' => $kitchenItems->count()]);
    }

    private function updateOrderTotals($order)
    {
        // Load items if not already loaded
        if (!$order->relationLoaded('items')) {
            $order->load('items');
        }
        
        $order->subtotal = $order->items->sum('total_price');
        
        $settings = CafeSetting::getSettings($order->branch_id);
        
        // Apply auto discount from settings
        $autoDiscount = $order->subtotal * ($settings->auto_discount / 100);
        
        // Apply tax
        $order->tax_amount = $order->subtotal * ($settings->tax_percentage / 100);
        
        // Apply service charge
        $order->service_charge = $order->subtotal * ($settings->service_charge_percentage / 100);
        
        // Calculate total (subtotal + tax + service - auto_discount - manual_discount)
        $order->total = $order->subtotal + $order->tax_amount + $order->service_charge - $autoDiscount - ($order->discount_amount ?? 0);
        
        $order->save();
    }

    private function deductIngredients($order)
    {
        foreach ($order->items as $item) {
            ProductRecipe::deductIngredients($item->product_id, $item->quantity);
        }
    }

    private function printToKitchen($order)
    {
        // Log print for kitchen
        KitchenPrintLog::logPrint(
            $order->id,
            null,
            'kitchen',
            'Kitchen Printer',
            'auto_printed'
        );
    }

    private function printToBar($order)
    {
        // Log print for bar
        KitchenPrintLog::logPrint(
            $order->id,
            null,
            'bar',
            'Bar Printer',
            'auto_printed'
        );
    }
}
