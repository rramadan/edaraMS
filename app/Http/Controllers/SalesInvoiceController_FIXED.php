<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Inventory;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\CashCollection;
use App\Models\ProductUnit;
use App\Models\SalesReturn;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class SalesInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $query = SalesInvoice::where('shop_id', $shop->id);

        if (!$user->is_owner && $user->employee) {
            $branch = $user->employee->branch;
            $query->where('branch_id', $branch->id);
        }

        if ($request->filled('search_invoice_number')) {
            $query->where('invoice_number', 'like', '%' . $request->search_invoice_number . '%');
        }

        if ($request->filled('search_employee')) {
            if (is_numeric($request->search_employee)) {
                $query->where('employee_id', $request->search_employee);
            } else {
                $query->whereHas('employee.user', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search_employee . '%');
                });
            }
        }

        if ($request->filled('search_date')) {
            $query->whereDate('created_at', $request->search_date);
        }

        $salesInvoices = $query->latest()->paginate(15);
        $employees = Employee::where('shop_id', $shop->id)->with('user')->get();

        return view('sales-invoices.index', compact('salesInvoices', 'employees'));
    }

    public function create()
    {
        $user = Auth::user();
        $shop = $user->shop;
        $branches = Branch::where('shop_id', $shop->id)->get();
        $employees = Employee::where('shop_id', $shop->id)->get();
        $customers = Customer::where('shop_id', $shop->id)->get();

        $selectedBranch = ($user->employee && $user->employee->branch) ? $user->employee->branch : $branches->first();
        $selectedEmployee = $user->employee;

        $inventories = collect();
        if ($selectedBranch) {
            $inventories = Inventory::where('shop_id', $shop->id)
                ->where('branch_id', $selectedBranch->id)
                ->where('quantity', '>', 0)
                ->get();
        }

        $allShopInventories = Inventory::where('shop_id', $shop->id)
            ->where('quantity', '>', 0)
            ->with('category')
            ->get();

        $inventoryIds = $allShopInventories->pluck('id');
        $productUnitsQuery = ProductUnit::whereIn('inventory_id', $inventoryIds)
            ->where('is_active', true)
            ->get();
        $productUnits = $productUnitsQuery->groupBy('inventory_id');

        return view('sales-invoices.create', compact(
            'branches', 'employees', 'customers', 'inventories', 
            'selectedBranch', 'selectedEmployee', 'allShopInventories', 'productUnits'
        ));
    }

    public function getCustomerInfo(Request $request)
    {
        $request->validate(['customer_id' => 'required|exists:customers,id']);

        $user = Auth::user();
        $shop = $user->shop;
        $customer = Customer::where('id', $request->customer_id)
            ->where('shop_id', $shop->id)
            ->withCount(['salesInvoices as unpaid_count' => function($q) {
                $q->where('remaining_balance', '>', 0);
            }])
            ->first();

        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        $lastSale = SalesInvoice::where('customer_id', $customer->id)
            ->where('shop_id', $shop->id)
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json([
            'debt' => (float) ($customer->debt ?? 0),
            'credit_limit' => (float) ($customer->credit_limit ?? 0),
            'unpaid_count' => (int) ($customer->unpaid_count ?? 0),
            'type' => $customer->customer_type ?? 'retail',
            'last_sale' => $lastSale ? $lastSale->created_at->format('Y-m-d H:i') : null,
        ]);
    }

    public function store(Request $request)
    {
        if ($request->customer_id === '') {
            $request->merge(['customer_id' => null]);
        }

        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'employee_id' => 'required|exists:employees,id',
            'customer_id' => 'nullable|exists:customers,id',
            'paid_amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,electronic,installment',
            'prior_debt_payment' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.inventory_id' => 'required|exists:inventories,id',
            'items.*.quantity' => 'required|numeric|gt:0',
            'items.*.product_unit_id' => 'nullable|exists:product_units,id',
        ], [
            'paid_amount.min' => 'المبلغ المدفوع لا يمكن أن يكون سالب.',
            'items.*.quantity.gt' => 'الكمية يجب أن تكون أكبر من صفر.',
        ]);

        $user = Auth::user();
        $shop = $user->shop;

        // Stock & unit validation
        $stockErrors = [];
        foreach ($request->items as $index => $item) {
            $inventory = Inventory::where('id', $item['inventory_id']) ->where('shop_id', $shop->id)->first();
            if (!$inventory) {
                $stockErrors[] = 'المنتج #' . ($index + 1) . ': غير موجود.';
                continue;
            }
            
            $quantityNeeded = $item['quantity'];
            if (isset($item['product_unit_id'])) {
                $unit = ProductUnit::find($item['product_unit_id']);
                if ($unit) {
                    $quantityNeeded *= $unit->conversion_factor;
                }
            }
            
            if ($inventory->quantity < $quantityNeeded) {
                $stockErrors[] = 'المنتج #' . ($index + 1) . ' (' . $inventory->product_name . '): الكمية المطلوبة (' . $quantityNeeded . ') > المتاحة (' . $inventory->quantity . ').';
            }
        }

        if (!empty($stockErrors)) {
            return back()->withErrors(['items' => $stockErrors])->withInput();
        }

        $customer = $request->customer_id ? Customer::where('id', $request->customer_id)->where('shop_id', $shop->id)->lockForUpdate()->first() : null;

        // Credit limit check
        if ($customer) {
            $subtotal = collect($request->items)->sum(fn($item) => {
                $inv = Inventory::find($item['inventory_id']);
                $price = $inv->selling_price;
                $qty = $item['quantity'];
                if (isset($item['product_unit_id'])) {
                    $unit = ProductUnit::find($item['product_unit_id']);
                    if ($unit && $unit->price) $price = $unit->price;
                    $qty *= $unit->conversion_factor;
                }
                return $qty * $price;
            });
            $discount = $request->discount ?? 0;
            $tax = $request->tax ?? 0;
            $finalTotal = $subtotal - $discount + $tax;
            $paid = $request->paid_amount ?? 0;
            $priorPay = $request->prior_debt_payment ?? 0;
            $projectedDebt = $customer->debt + max(0, $finalTotal - $paid) - $priorPay;
            if ($projectedDebt > $customer->credit_limit && !$user->is_owner) {
                return back()->withErrors(['customer_id' => 'المديونية ستتجاوز الحد الائتماني (' . number_format($customer->credit_limit, 2) . ' ج.م)'])->withInput();
            }
        }

        $salesInvoice = DB::transaction(function () use ($request, $shop, $user, $customer) {
            // Calculate accurate totals
            $subtotal = 0;
            $itemsData = [];
            foreach ($request->items as $item) {
                $inventory = Inventory::lockForUpdate()->find($item['inventory_id']);
                $price = $inventory->selling_price;
                $displayQuantity = $item['quantity'];
                $baseQuantity = $displayQuantity;

                $productUnitId = $item['product_unit_id'] ?? null;
                if ($productUnitId) {
                    $unit = ProductUnit::find($productUnitId);
                    if ($unit) {
                        $baseQuantity *= $unit->conversion_factor;
                        if ($unit->price > 0) $price = $unit->price;
                    }
                }

                $lineTotal = $displayQuantity * $price;
                $subtotal += $lineTotal;

                $itemsData[] = compact('inventory', 'displayQuantity', 'baseQuantity', 'price', 'lineTotal', 'productUnitId');
            }

            $discount = $request->discount ?? 0;
            $tax = $request->tax ?? 0;
            $finalTotal = $subtotal - $discount + $tax;
            $paidAmount = $request->paid_amount ?? 0;
            $priorDebtPayment = $request->prior_debt_payment ?? 0;
            $remainingBalance = max(0, $finalTotal - $paidAmount);
            $status = $remainingBalance <= 0 ? 'paid' : 'partial';
            $invoiceNumber = 'SI-' . date('Ymd') . str_pad(SalesInvoice::whereYear('created_at', date('Y'))->count() + 1, 4, '0', STR_PAD_LEFT);

            $salesInvoice = SalesInvoice::create([
                'invoice_number' => $invoiceNumber,
                'shop_id' => $shop->id,
                'branch_id' => $request->branch_id,
                'employee_id' => $request->employee_id,
                'customer_id' => $request->customer_id,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $finalTotal,
                'payment_method' => $request->payment_method,
                'payment_amount' => $paidAmount,
                'prior_debt' => $customer?->debt ?? 0,
                'prior_debt_payment' => $priorDebtPayment,
                'remaining_balance' => $remainingBalance,
                'status' => $status,
            ]);

            // Items & inventory deduction
            foreach ($itemsData as $itemData) {
                SalesInvoiceItem::create([
                    'sales_invoice_id' => $salesInvoice->id,
                    'inventory_id' => $itemData['inventory']->id,
                    'product_unit_id' => $itemData['productUnitId'],
                    'quantity' => $itemData['displayQuantity'],
                    'base_quantity' => $itemData['baseQuantity'],
                    'price' => $itemData['price'],
                    'total' => $itemData['lineTotal'],
                ]);

                // Deduct (expiry-aware if method exists)
                if (method_exists($itemData['inventory'], 'deductFromBatches')) {
                    $itemData['inventory']->deductFromBatches($itemData['baseQuantity']);
                } else {
                    $itemData['inventory']->decrement('quantity', $itemData['baseQuantity']);
                }
            }

            // Cash collections & debt update
            if ($customer) {
                if ($priorDebtPayment > 0) {
                    CashCollection::create([
                        'customer_id' => $customer->id,
                        'shop_id' => $shop->id,
                        'branch_id' => $request->branch_id,
                        'employee_id' => $request->employee_id,
                        'amount' => $priorDebtPayment,
                        'payer_name' => $customer->name,
                        'collection_date' => now(),
                        'payment_method' => $request->payment_method,
                        'notes' => "دفع مديونية سابقة مع فاتورة #{$invoiceNumber}",
                    ]);
                }

                if ($paidAmount > 0) {
                    CashCollection::create([
                        'customer_id' => $customer->id,
                        'shop_id' => $shop->id,
                        'branch_id' => $request->branch_id,
                        'employee_id' => $request->employee_id,
                        'amount' => $paidAmount,
                        'payer_name' => $customer->name,
                        'collection_date' => now(),
                        'payment_method' => $request->payment_method,
                        'notes' => "دفع فاتورة بيع #{$invoiceNumber}",
                    ]);
                }

                $netDebtChange = $remainingBalance - $priorDebtPayment;
                if ($netDebtChange != 0) {
                    $customer->increment('debt', $netDebtChange > 0 ? $netDebtChange : 0);
                    if ($netDebtChange < 0) $customer->decrement('debt', abs($netDebtChange));
                }
            }

            Log::info('Sales invoice created successfully', ['invoice_id' => $salesInvoice->id]);

            return $salesInvoice;
        });

        return redirect()->route('sales-invoices.show', $salesInvoice)
            ->with('success', 'تم إنشاء فاتورة البيع رقم ' . $salesInvoice->invoice_number . ' بنجاح');
    }

    public function show(SalesInvoice $salesInvoice)
    {
        if (!Auth::user()->shop || $salesInvoice->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        $salesInvoice->load(['branch', 'employee.user', 'customer', 'items.inventory.category', 'items.productUnit']);

        return view('sales-invoices.show', compact('salesInvoice'));
    }

    public function destroy(SalesInvoice $salesInvoice)
    {
        if ($salesInvoice->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        if ($salesInvoice->status === 'cancelled') {
            return redirect()->route('sales-invoices.index')->with('error', 'الفاتورة ملغاة مسبقاً.');
        }

        $salesInvoice->update(['status' => 'cancelled']);

        return redirect()->route('sales-invoices.index')->with('success', 'تم إلغاء الفاتورة بنجاح.');
    }
}

