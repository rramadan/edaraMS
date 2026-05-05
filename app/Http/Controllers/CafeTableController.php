<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\CafeOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CafeTableController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $tables = CafeTable::where('branch_id', $branchId)
            ->with(['currentOrder', 'currentOrder.items'])
            ->get();

        return view('cafe.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:255',
            'chairs' => 'required|integer|min:1',
        ]);

        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Check if table number already exists
        $exists = CafeTable::where('branch_id', $branchId)
            ->where('table_number', $request->table_number)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'رقم الطاولة موجود بالفعل');
        }

        CafeTable::create([
            'branch_id' => $branchId,
            'table_number' => $request->table_number,
            'chairs' => $request->chairs,
            'status' => 'empty',
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'تم إضافة الطاولة بنجاح');
    }

    public function update(Request $request, $id)
    {
        $table = CafeTable::findOrFail($id);

        $request->validate([
            'table_number' => 'required|string|max:255',
            'chairs' => 'required|integer|min:1',
        ]);

        $table->update($request->all());

        return redirect()->back()->with('success', 'تم تحديث الطاولة بنجاح');
    }

    public function destroy($id)
    {
        $table = CafeTable::findOrFail($id);

        // Check if table has active orders
        $hasActiveOrders = CafeOrder::where('table_id', $table->id)
            ->whereIn('status', ['pending', 'preparing', 'ready', 'served'])
            ->exists();

        if ($hasActiveOrders) {
            return redirect()->back()->with('error', 'لا يمكن حذف الطاولة عليها طلبات نشطة');
        }

        $table->delete();

        return redirect()->back()->with('success', 'تم حذف الطاولة بنجاح');
    }

    public function changeStatus(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:cafe_tables,id',
            'status' => 'required|in:empty,occupied,reserved',
        ]);

        $table = CafeTable::findOrFail($request->table_id);
        $table->status = $request->status;
        $table->save();

        return response()->json(['success' => true, 'table' => $table]);
    }

    public function transfer(Request $request)
    {
        $request->validate([
            'from_table_id' => 'required|exists:cafe_tables,id',
            'to_table_id' => 'required|exists:cafe_tables,id|different:from_table_id',
        ]);

        $fromTable = CafeTable::findOrFail($request->from_table_id);
        $toTable = CafeTable::findOrFail($request->to_table_id);

        // Find active order on source table
        $order = CafeOrder::where('table_id', $fromTable->id)
            ->whereIn('status', ['pending', 'preparing', 'ready', 'served'])
            ->first();

        if (!$order) {
            return response()->json(['error' => 'لا يوجد طلب نشط على هذه الطاولة'], 404);
        }

        // Transfer order to new table
        $order->table_id = $toTable->id;
        $order->save();

        // Update table statuses
        $fromTable->status = 'empty';
        $fromTable->save();

        $toTable->status = 'occupied';
        $toTable->save();

        return response()->json(['success' => true]);
    }

    public function merge(Request $request)
    {
        $request->validate([
            'table_ids' => 'required|array|min:2',
            'table_ids.*' => 'exists:cafe_tables,id',
        ]);

        $tables = CafeTable::whereIn('id', $request->table_ids)->get();
        
        // Find orders to merge
        $orders = CafeOrder::whereIn('table_id', $request->table_ids)
            ->whereIn('status', ['pending', 'preparing', 'ready', 'served'])
            ->get();

        if ($orders->count() < 2) {
            return redirect()->back()->with('error', 'لا توجد طلبات كافية للدمج');
        }

        // Get first order as base
        $mainOrder = $orders->first();
        
        // Merge other orders into main order
        foreach ($orders->skip(1) as $order) {
            foreach ($order->items as $item) {
                $item->cafe_order_id = $mainOrder->id;
                $item->save();
            }
            $order->status = 'cancelled';
            $order->save();
        }

        // Update main order totals
        $mainOrder->subtotal = $mainOrder->items->sum('total_price');
        $mainOrder->save();

        // Update table statuses
        foreach ($tables as $table) {
            $hasOtherOrders = CafeOrder::where('table_id', $table->id)
                ->where('id', '!=', $mainOrder->id)
                ->whereIn('status', ['pending', 'preparing', 'ready', 'served'])
                ->exists();

            if (!$hasOtherOrders) {
                $table->status = 'empty';
                $table->save();
            }
        }

        $mainOrder->table_id = $tables->first()->id;
        $mainOrder->save();

        return redirect()->back()->with('success', 'تم دمج الطاولات بنجاح');
    }

    /**
     * Get all orders for a specific table
     * Filtered: Today's orders only, unpaid/partial only
     */
    public function getTableOrders($id)
    {
        $table = CafeTable::with(['currentOrder', 'currentOrder.items.product', 'currentOrder.user'])
            ->findOrFail($id);

        // Get today's unpaid orders for this table
        $orders = CafeOrder::where('table_id', $id)
            ->whereDate('created_at', today())
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->with(['items.product', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate totals for each order
        $settings = \App\Models\CafeSetting::getSettings($table->branch_id);
        
        $ordersWithTotals = $orders->map(function ($order) use ($settings) {
            $subtotal = (float) $order->subtotal;
            $autoDiscount = round($subtotal * (($settings->auto_discount ?? 0) / 100), 2);
            $order->tax_amount = round($subtotal * (($settings->tax_percentage ?? 0) / 100), 2);
            $order->service_charge = round($subtotal * (($settings->service_charge_percentage ?? 0) / 100), 2);
            $manualDiscount = (float) ($order->discount_amount ?? 0);

            $total = $subtotal + $order->tax_amount + $order->service_charge - $autoDiscount - $manualDiscount;
            $order->total_with_extras = round($total, 2);
            return $order;
        });

        return response()->json([
            'table' => $table,
            'orders' => $ordersWithTotals,
            'settings' => $settings
        ]);
    }

    /**
     * Process bulk payment for all orders of a table
     */
    public function processBulkPayment(Request $request)
    {
        try {
            $request->validate([
                'table_id' => 'required|exists:cafe_tables,id',
                'payment_method' => 'required|in:cash,visa,wallet',
                'amount_paid' => 'required|numeric|min:0',
            ]);

            $tableId = $request->table_id;
            
            // Get today's unpaid orders for this table
            $orders = CafeOrder::where('table_id', $tableId)
                ->whereDate('created_at', today())
                ->whereIn('payment_status', ['unpaid', 'partial'])
                ->with('items')
                ->get();

            if ($orders->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد طلبات غير مدفوعة لهذه الطاولة',
                ]);
            }

            $settings = \App\Models\CafeSetting::getSettings($orders->first()->branch_id);
            
            // Calculate total with extras same as getTableOrders
            // This ensures the total matches what's displayed in the view
            $totalAmount = 0;
            foreach ($orders as $order) {
                $subtotal = (float) $order->subtotal;
                $autoDiscount = round($subtotal * (($settings->auto_discount ?? 0) / 100), 2);
                $taxAmount = round($subtotal * (($settings->tax_percentage ?? 0) / 100), 2);
                $serviceCharge = round($subtotal * (($settings->service_charge_percentage ?? 0) / 100), 2);
                $manualDiscount = (float) ($order->discount_amount ?? 0);

                $orderTotalWithExtras = $subtotal + $taxAmount + $serviceCharge - $autoDiscount - $manualDiscount;
                $totalAmount += round($orderTotalWithExtras, 2);
            }
            $totalAmount = round($totalAmount, 2);

            $amountPaid = (float) $request->amount_paid;
            
            // Validate that paid amount is sufficient (with tolerance for floating point)
            $tolerance = 0.01;
            if ($amountPaid + $tolerance < $totalAmount) {
                return response()->json([
                    'success' => false,
                    'message' => 'المبلغ المدفوع أقل من الإجمالي',
                    'total_required' => $totalAmount,
                    'amount_short' => $totalAmount - $amountPaid,
                ]);
            }

            if ($amountPaid >= $totalAmount) {
                $paidOrderIds = [];
                // Process payment for all orders
                foreach ($orders as $order) {
                    $order->payment_method = $request->payment_method;
                    $order->payment_status = 'paid';
                    $order->status = 'completed';
                    $order->save();
                    $paidOrderIds[] = $order->id;

                    // Deduct ingredients from inventory
                    try {
                        foreach ($order->items as $item) {
                            \App\Models\ProductRecipe::deductIngredients($item->product_id, $item->quantity);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Deduct ingredients error: ' . $e->getMessage());
                    }

                    // Update shift totals
                    if ($order->shift_id) {
                        $shift = \App\Models\Shift::find($order->shift_id);
                        if ($shift) {
                            $shift->total_sales += $order->total;
                            $shift->save();
                        }
                    }
                }

                // Free up the table
                CafeTable::where('id', $tableId)->update(['status' => 'empty']);

                return response()->json([
                    'success' => true,
                    'total_paid' => $totalAmount,
                    'orders_count' => $orders->count(),
                    'change' => $amountPaid - $totalAmount,
                    'paid_order_ids' => $paidOrderIds,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'المبلغ المدفوع أقل من الإجمالي',
                    'total_required' => $totalAmount,
                    'amount_short' => $totalAmount - $amountPaid,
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

    /**
     * Process payment for a specific order from table view
     */
    public function processTablePayment(Request $request, $orderId)
    {
        try {
            $request->validate([
                'payment_method' => 'required|in:cash,visa,wallet',
                'amount_paid' => 'required|numeric|min:0',
            ]);

            $order = CafeOrder::with('items')->findOrFail($orderId);
            
            // Calculate total with extras same as getTableOrders
            // This ensures the total matches what's displayed in the view
            $settings = \App\Models\CafeSetting::getSettings($order->branch_id);
            $subtotal = (float) $order->subtotal;
            $autoDiscount = round($subtotal * (($settings->auto_discount ?? 0) / 100), 2);
            $taxAmount = round($subtotal * (($settings->tax_percentage ?? 0) / 100), 2);
            $serviceCharge = round($subtotal * (($settings->service_charge_percentage ?? 0) / 100), 2);
            $manualDiscount = (float) ($order->discount_amount ?? 0);
            
            $totalWithExtras = $subtotal + $taxAmount + $serviceCharge - $autoDiscount - $manualDiscount;

            $amountPaid = (float) $request->amount_paid;
            $total = round((float) $totalWithExtras, 2);

            // Validate that paid amount is sufficient (with tolerance for floating point)
            $tolerance = 0.01;
            if ($amountPaid + $tolerance < $total) {
                return response()->json([
                    'success' => false,
                    'message' => 'المبلغ المدفوع أقل من الإجمالي',
                    'total' => $total,
                    'amount_paid' => $amountPaid,
                    'remaining' => $total - $amountPaid,
                ]);
            }

            // Update order total with extras before saving
            $order->total = $totalWithExtras;
            
            // Process full payment
            $order->payment_method = $request->payment_method;
            $order->payment_status = 'paid';
            $order->status = 'completed';
            $order->save();

            // Deduct ingredients from inventory
            try {
                foreach ($order->items as $item) {
                    \App\Models\ProductRecipe::deductIngredients($item->product_id, $item->quantity);
                }
            } catch (\Exception $e) {
                \Log::error('Deduct ingredients error: ' . $e->getMessage());
            }

            // Free up the table
            if ($order->table_id) {
                CafeTable::where('id', $order->table_id)->update(['status' => 'empty']);
            }

            // Update shift totals
            if ($order->shift_id) {
                $shift = \App\Models\Shift::find($order->shift_id);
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
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }

    /**
     * Print table orders
     */
    public function print(Request $request, $id)
    {
        $table = CafeTable::findOrFail($id);
        
        $query = CafeOrder::where('table_id', $id)
            ->with(['items.product', 'user']);

        if ($request->has('order_id')) {
            $query->where('id', $request->order_id);
        } elseif ($request->has('order_ids')) {
            $ids = explode(',', $request->order_ids);
            $query->whereIn('id', $ids);
        } else {
            $query->whereDate('created_at', today());
            if (!$request->has('include_paid')) {
                $query->whereIn('payment_status', ['unpaid', 'partial']);
            }
        }

        $orders = $query->get();

        $settings = \App\Models\CafeSetting::getSettings($table->branch_id);

        return view('cafe.tables.print', compact('table', 'orders', 'settings'));
    }
}
