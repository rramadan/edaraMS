<?php

namespace App\Http\Controllers;

use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Inventory;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesReturnController extends Controller
{
    /**
     * Display a listing of sales returns
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        // Build query
        $query = SalesReturn::where('shop_id', $shop->id)->with(['customer', 'employee.user', 'originalInvoice', 'branch']);

        // If not owner, restrict to user's branch
        if (!$user->is_owner && $user->employee) {
            $branch = $user->employee->branch;
            $query->where('branch_id', $branch->id);
        }

        // Apply filters
        if ($request->has('search_return_number') && !empty($request->search_return_number)) {
            $query->where('return_number', 'like', '%' . $request->search_return_number . '%');
        }

        if ($request->has('search_invoice_number') && !empty($request->search_invoice_number)) {
            $query->whereHas('originalInvoice', function ($q) use ($request) {
                $q->where('invoice_number', 'like', '%' . $request->search_invoice_number . '%');
            });
        }

        if ($request->has('search_customer') && !empty($request->search_customer)) {
            if (is_numeric($request->search_customer)) {
                $query->where('customer_id', $request->search_customer);
            } else {
                $query->whereHas('customer', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search_customer . '%');
                });
            }
        }

        if ($request->has('search_employee') && !empty($request->search_employee)) {
            if (is_numeric($request->search_employee)) {
                $query->where('employee_id', $request->search_employee);
            } else {
                $query->whereHas('employee.user', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search_employee . '%');
                });
            }
        }

        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->has('return_type') && !empty($request->return_type)) {
            $query->where('return_type', $request->return_type);
        }

        $salesReturns = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get filter options
        $employees = Employee::where('shop_id', $shop->id)->with('user')->get();
        $customers = Customer::where('shop_id', $shop->id)->get();
        $branches = Branch::where('shop_id', $shop->id)->get();

        // Calculate totals
        $totalReturnAmount = SalesReturn::where('shop_id', $shop->id)
            ->where('status', 'completed')
            ->sum('total_return_amount');

        return view('sales-returns.index', compact('salesReturns', 'employees', 'customers', 'branches', 'totalReturnAmount'));
    }

    /**
     * Show form to create return for specific invoice
     */
    public function create(SalesInvoice $salesInvoice)
    {
        $user = Auth::user();
        $shop = $user->shop;

        // Verify invoice belongs to user's shop
        if ($salesInvoice->shop_id !== $shop->id) {
            abort(403);
        }

        // Check if user has permission on this invoice's branch
        if (!$user->is_owner && $user->employee) {
            if ($user->employee->branch_id !== $salesInvoice->branch_id) {
                abort(403);
            }
        }

        // Get invoice items
        $invoiceItems = $salesInvoice->items()->with('inventory')->get();

        // Calculate existing returns
        $existingReturns = SalesReturnItem::whereHas('returnRecord', function ($q) use ($salesInvoice) {
            $q->where('original_invoice_id', $salesInvoice->id)
              ->where('status', 'completed');
        })->get()->groupBy('product_id');

        return view('sales-returns.create', compact('salesInvoice', 'invoiceItems', 'existingReturns'));
    }

    /**
     * Store the return
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        // إنشاء قواعد validation مختلفة حسب نوع المرتجع
        $rules = [
            'original_invoice_id' => 'required|exists:sales_invoices,id',
            'reason' => 'nullable|string|max:500',
            'return_type' => 'required|in:full,partial',
            'refund_method' => 'required|in:cash,credit,exchange',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:inventories,id',
        ];

        // إضافة شرط الكمية بناءً على نوع المرتجع
        if ($request->return_type === 'full') {
            // في المرتجع الكامل: جميع المنتجات يجب > 0
            $rules['items.*.quantity'] = 'required|numeric|min:0.01';
        } else {
            // في المرتجع الجزئي: يسمح بـ 0
            $rules['items.*.quantity'] = 'required|numeric|min:0';
        }

        $request->validate($rules, [
            'items.required' => 'يجب اختيار منتج واحد على الأقل',
            'items.min' => 'يجب اختيار منتج واحد على الأقل',
            'items.*.quantity.min' => 'يجب إدخال كمية أكبر من صفر لكل منتج مختار',
        ]);

        $invoice = SalesInvoice::find($request->original_invoice_id);

        // Verify invoice belongs to shop
        if ($invoice->shop_id !== $shop->id) {
            abort(403);
        }

        // Verify user has access to this branch
        if (!$user->is_owner && $user->employee) {
            if ($user->employee->branch_id !== $invoice->branch_id) {
                abort(403);
            }
        }

        // Use transaction for data consistency
        try {
            $salesReturn = DB::transaction(function () use ($request, $invoice, $shop, $user) {
                $totalReturnAmount = 0;
                $returnNumber = 'SR-' . time() . '-' . rand(1000, 9999);

                // فلتر المنتجات التي لديها كمية (تجاهل الأصفار)
                $itemsWithQuantity = array_filter($request->items, function ($item) {
                    return isset($item['quantity']) && floatval($item['quantity']) > 0;
                });

                if (empty($itemsWithQuantity)) {
                    throw new \Exception("يجب اختيار منتج واحد على الأقل للمرتجع");
                }

                // Validate quantities against invoice
                $validationErrors = [];
                foreach ($itemsWithQuantity as $itemData) {
                    $invoiceItem = $invoice->items()->where('inventory_id', $itemData['product_id'])->first();
                    if (!$invoiceItem) {
                        throw new \Exception("المنتج غير موجود في الفاتورة الأصلية");
                    }

                    // Get existing returns for this product
                    $existingReturnQty = SalesReturnItem::whereHas('returnRecord', function ($q) use ($invoice) {
                        $q->where('original_invoice_id', $invoice->id)
                          ->where('status', 'completed');
                    })->where('product_id', $itemData['product_id'])
                    ->sum('quantity');

                    $availableForReturn = $invoiceItem->quantity - $existingReturnQty;

                    if ($itemData['quantity'] > $availableForReturn) {
                        throw new \Exception("الكمية المرتجعة للمنتج تتجاوز الكمية المتاحة: " . $invoiceItem->inventory->product_name);
                    }

                    $subtotal = $itemData['quantity'] * $invoiceItem->price;
                    $totalReturnAmount += $subtotal;
                }

                // Create sales return
                $salesReturn = SalesReturn::create([
                    'return_number' => $returnNumber,
                    'original_invoice_id' => $invoice->id,
                    'shop_id' => $shop->id,
                    'branch_id' => $invoice->branch_id,
                    'employee_id' => $invoice->employee_id,
                    'customer_id' => $invoice->customer_id,
                    'total_return_amount' => $totalReturnAmount,
                    'reason' => $request->reason,
                    'return_type' => $request->return_type,
                    'refund_method' => $request->refund_method,
                    'status' => 'completed',
                    'created_by' => $user->id,
                ]);

                // Create return items and update inventory
                foreach ($itemsWithQuantity as $itemData) {
                    $invoiceItem = $invoice->items()->where('inventory_id', $itemData['product_id'])->first();
                    $inventory = Inventory::find($itemData['product_id']);

                    SalesReturnItem::create([
                        'return_id' => $salesReturn->id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'price' => $invoiceItem->price,
                        'subtotal' => $itemData['quantity'] * $invoiceItem->price,
                        'original_quantity' => $invoiceItem->quantity,
                    ]);

                    // Return quantity to inventory
                    $inventory->increment('quantity', $itemData['quantity']);
                }

                // Update customer balance if credit return
                if ($request->refund_method === 'credit' && $invoice->customer_id) {
                    $customer = Customer::find($invoice->customer_id);
                    $customer->decrement('balance', $totalReturnAmount);
                }

                return $salesReturn;
            });

            return redirect()->route('sales-returns.show', $salesReturn)
                ->with('success', 'تم إنشاء فاتورة المرتجع بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Show return details
     */
    public function show(SalesReturn $salesReturn)
    {
        $user = Auth::user();
        $shop = $user->shop;

        if ($salesReturn->shop_id !== $shop->id) {
            abort(403);
        }

        // Check branch access
        if (!$user->is_owner && $user->employee) {
            if ($user->employee->branch_id !== $salesReturn->branch_id) {
                abort(403);
            }
        }

        $salesReturn->load(['items.product', 'customer', 'employee.user', 'originalInvoice', 'creator']);

        return view('sales-returns.show', compact('salesReturn'));
    }

    /**
     * Show edit form
     */
    public function edit(SalesReturn $salesReturn)
    {
        $user = Auth::user();
        $shop = $user->shop;

        if ($salesReturn->shop_id !== $shop->id) {
            abort(403);
        }

        // Verify user is owner or manager
        if (!$user->is_owner && $user->employee && $user->employee->role_id) {
            $role = $user->employee->role;
            if (!in_array($role->name, ['Manager', 'Owner'])) {
                abort(403);
            }
        }

        $salesReturn->load(['items', 'originalInvoice.items']);

        // Get existing return quantities
        $existingReturns = SalesReturnItem::whereHas('returnRecord', function ($q) use ($salesReturn) {
            $q->where('original_invoice_id', $salesReturn->original_invoice_id)
              ->where('status', 'completed')
              ->where('id', '!=', $salesReturn->id);
        })->get()->groupBy('product_id');

        return view('sales-returns.edit', compact('salesReturn', 'existingReturns'));
    }

    /**
     * Update return
     */
    public function update(Request $request, SalesReturn $salesReturn)
    {
        $user = Auth::user();
        $shop = $user->shop;

        if ($salesReturn->shop_id !== $shop->id) {
            abort(403);
        }

        // إنشاء قواعد validation مختلفة حسب نوع المرتجع
        $rules = [
            'reason' => 'nullable|string|max:500',
            'refund_method' => 'required|in:cash,credit,exchange',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:inventories,id',
        ];

        // إضافة شرط الكمية بناءً على نوع المرتجع
        if ($salesReturn->return_type === 'full') {
            // في المرتجع الكامل: جميع المنتجات يجب > 0
            $rules['items.*.quantity'] = 'required|numeric|min:0.01';
        } else {
            // في المرتجع الجزئي: يسمح بـ 0
            $rules['items.*.quantity'] = 'required|numeric|min:0';
        }

        $request->validate($rules, [
            'items.required' => 'يجب اختيار منتج واحد على الأقل',
            'items.min' => 'يجب اختيار منتج واحد على الأقل',
            'items.*.quantity.min' => 'يجب إدخال كمية أكبر من صفر لكل منتج مختار',
        ]);

        try {
            DB::transaction(function () use ($request, $salesReturn) {
                $invoice = $salesReturn->originalInvoice;
                $oldTotalAmount = $salesReturn->total_return_amount;
                $newTotalAmount = 0;

                // فلتر المنتجات التي لديها كمية
                $itemsWithQuantity = array_filter($request->items, function ($item) {
                    return isset($item['quantity']) && floatval($item['quantity']) > 0;
                });

                if (empty($itemsWithQuantity)) {
                    throw new \Exception("يجب اختيار منتج واحد على الأقل للمرتجع");
                }

                // Restore inventory from old items
                foreach ($salesReturn->items as $item) {
                    $item->product->decrement('quantity', $item->quantity);
                }

                // Clear old items
                $salesReturn->items()->delete();

                // Validate and create new items
                foreach ($itemsWithQuantity as $itemData) {
                    $invoiceItem = $invoice->items()->where('inventory_id', $itemData['product_id'])->first();
                    if (!$invoiceItem) {
                        throw new \Exception("المنتج غير موجود في الفاتورة الأصلية");
                    }

                    $subtotal = $itemData['quantity'] * $invoiceItem->price;
                    $newTotalAmount += $subtotal;

                    SalesReturnItem::create([
                        'return_id' => $salesReturn->id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'price' => $invoiceItem->price,
                        'subtotal' => $subtotal,
                        'original_quantity' => $invoiceItem->quantity,
                    ]);

                    // Update inventory
                    $invoiceItem->inventory->increment('quantity', $itemData['quantity']);
                }

                // Update return amount and refund method
                $salesReturn->update([
                    'total_return_amount' => $newTotalAmount,
                    'reason' => $request->reason,
                    'refund_method' => $request->refund_method,
                ]);

                // Update customer balance if needed
                if ($invoice->customer_id) {
                    $customer = Customer::find($invoice->customer_id);
                    $amountDifference = $oldTotalAmount - $newTotalAmount;

                    if ($request->refund_method === 'credit') {
                        $customer->increment('balance', $amountDifference);
                    }
                }
            });

            return redirect()->route('sales-returns.show', $salesReturn)
                ->with('success', 'تم تحديث فاتورة المرتجع بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Delete return
     */
    public function destroy(SalesReturn $salesReturn)
    {
        $user = Auth::user();
        $shop = $user->shop;

        if ($salesReturn->shop_id !== $shop->id) {
            abort(403);
        }

        // Only owner can delete
        if (!$user->is_owner) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($salesReturn) {
                $invoice = $salesReturn->originalInvoice;

                // Restore inventory quantities
                foreach ($salesReturn->items as $item) {
                    $item->product->decrement('quantity', $item->quantity);
                }

                // Restore customer balance if credit method
                if ($salesReturn->refund_method === 'credit' && $invoice->customer_id) {
                    $customer = Customer::find($invoice->customer_id);
                    $customer->increment('balance', $salesReturn->total_return_amount);
                }

                // Delete return items
                $salesReturn->items()->delete();

                // Delete return
                $salesReturn->delete();
            });

            return redirect()->route('sales-returns.index')
                ->with('success', 'تم حذف فاتورة المرتجع بنجاح');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Print return
     */
    public function print(SalesReturn $salesReturn)
    {
        $user = Auth::user();
        $shop = $user->shop;

        if ($salesReturn->shop_id !== $shop->id) {
            abort(403);
        }

        $salesReturn->load(['items.product', 'customer', 'employee.user', 'originalInvoice', 'creator']);

        return view('sales-returns.print', compact('salesReturn'));
    }

    /**
     * Export to PDF
     */
    public function exportPdf(SalesReturn $salesReturn)
    {
        $user = Auth::user();
        $shop = $user->shop;

        if ($salesReturn->shop_id !== $shop->id) {
            abort(403);
        }

        $salesReturn->load(['items.product', 'customer', 'employee.user', 'originalInvoice', 'creator']);

        $pdf = Pdf::loadView('sales-returns.pdf', compact('salesReturn'));
        return $pdf->download('sales-return-' . $salesReturn->return_number . '.pdf');
    }
}
