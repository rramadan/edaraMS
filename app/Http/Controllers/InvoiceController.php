<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Supplier;
use App\Models\Inventory;
use App\Models\ProductBatch;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $shop = $user->shop;

        $invoices = Invoice::whereHas('supplier', function ($query) use ($shop) {
            $query->where('shop_id', $shop->id);
        })->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $user = Auth::user();
        $shop = $user->shop;
        $suppliers = Supplier::where('shop_id', $shop->id)->get();
        $inventories = Inventory::where('shop_id', $shop->id)->get();

        return view('invoices.create', compact('suppliers', 'inventories'));
    }

public function store(Request $request)
    {
        // Custom validation - accept either inventory_id or product_name for each item
        $items = $request->items ?? [];
        foreach ($items as $index => $item) {
            if (empty($item['inventory_id']) && empty($item['product_name'])) {
                return redirect()->back()->withErrors(['items.' . $index . '.inventory_id' => 'يجب اختيار منتج أو إدخال اسم منتج جديد']);
            }
        }

        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'paid' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,overdue',
            'items' => 'required|array|min:1',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.selling_price' => 'nullable|numeric|min:0',
            'items.*.wholesale_price' => 'nullable|numeric|min:0',
            'items.*.expiry_date' => 'nullable|date',
            'items.*.production_date' => 'nullable|date',
            'items.*.batch_number' => 'nullable|string|max:255',
        ]);

$user = Auth::user();
        $shop = $user->shop;

        // Ensure the supplier belongs to the user's shop
        $supplier = Supplier::where('id', $request->supplier_id)->where('shop_id', $shop->id)->first();
        if (!$supplier) {
            abort(403);
        }

        // Process items - handle both inventory_id and product_name
        $inventoryService = new InventoryService();
        $processedItems = [];

        foreach ($request->items as $item) {
            // If product_name is provided but not inventory_id, create/find the product
            if (empty($item['inventory_id']) && !empty($item['product_name'])) {
                $inventory = $inventoryService->findOrCreateProduct(
                    $item['product_name'],
                    $item['category_id'] ?? null,
                    $item['price'] ?? null,
                    $item['selling_price'] ?? null,
                    $item['wholesale_price'] ?? null,
                    $item['unit'] ?? null
                );
                $item['inventory_id'] = $inventory->id;
            }

            // Ensure inventory belongs to user's shop
            $inventory = Inventory::where('id', $item['inventory_id'])->where('shop_id', $shop->id)->first();
            if (!$inventory) {
                abort(403);
            }

            $processedItems[] = $item;
        }

DB::transaction(function () use ($request, &$invoice, $processedItems) {
            $total = 0;
            foreach ($processedItems as $item) {
                $total += $item['quantity'] * $item['price'];
            }

            $paidAmount = $request->paid ?? 0;

            $invoice = Invoice::create([
                'supplier_id' => $request->supplier_id,
                'total' => $total,
                'paid' => $paidAmount,
                'due_date' => $request->due_date,
                'status' => $request->status,
            ]);

            foreach ($processedItems as $item) {
                $invoiceItem = InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'inventory_id' => $item['inventory_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['quantity'] * $item['price'],
                ]);

                $inventory = Inventory::find($item['inventory_id']);
                if ($inventory) {
                    $inventory->purchase_price = $item['price'];
                    if (isset($item['selling_price'])) {
                        $inventory->selling_price = $item['selling_price'];
                    }
                    if (isset($item['wholesale_price'])) {
                        $inventory->wholesale_price = $item['wholesale_price'];
                    }
                    $inventory->increment('quantity', $item['quantity']);
                    $inventory->save();
                }

                ProductBatch::create([
                    'inventory_id' => $item['inventory_id'],
                    'invoice_item_id' => $invoiceItem->id,
                    'quantity' => $item['quantity'],
                    'purchase_price' => $item['price'],
                    'production_date' => $item['production_date'] ?? null,
                    'expiry_date' => $item['expiry_date'] ?? null,
                    'batch_number' => $item['batch_number'] ?? null,
                ]);
            }

            // Update supplier balance
            $supplier = Supplier::find($request->supplier_id);
            if ($supplier) {
                $supplier->increment('balance', $total - $paidAmount);
            }
        });

        return redirect()->route('invoices.show', $invoice)->with('success', 'تم إنشاء الفاتورة بنجاح.');
    }

    public function show(Invoice $invoice)
    {
        // Ensure the invoice's supplier belongs to the user's shop
        if ($invoice->supplier->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        $invoice->load(['supplier', 'items.inventory']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        // Ensure the invoice's supplier belongs to the user's shop
        if ($invoice->supplier->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        $user = Auth::user();
        $shop = $user->shop;
        $suppliers = Supplier::where('shop_id', $shop->id)->get();
        $inventories = Inventory::where('shop_id', $shop->id)->get();

        return view('invoices.edit', compact('invoice', 'suppliers', 'inventories'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        // Ensure the invoice's supplier belongs to the user's shop
        if ($invoice->supplier->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'paid' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,overdue',
            'items' => 'required|array|min:1',
            'items.*.inventory_id' => 'required|exists:inventories,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.selling_price' => 'nullable|numeric|min:0',
            'items.*.wholesale_price' => 'nullable|numeric|min:0',
            'items.*.expiry_date' => 'nullable|date',
            'items.*.production_date' => 'nullable|date',
            'items.*.batch_number' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $shop = $user->shop;

        // Ensure the supplier belongs to the user's shop
        $supplier = Supplier::where('id', $request->supplier_id)->where('shop_id', $shop->id)->first();
        if (!$supplier) {
            abort(403);
        }

        // Ensure all inventories belong to the user's shop
        foreach ($request->items as $item) {
            $inventory = Inventory::where('id', $item['inventory_id'])->where('shop_id', $shop->id)->first();
            if (!$inventory) {
                abort(403);
            }
        }

        try {
            DB::transaction(function () use ($request, $invoice) {
                // Revert old supplier balance
                $oldSupplier = $invoice->supplier;
                if ($oldSupplier) {
                    $oldSupplier->decrement('balance', $invoice->total - $invoice->paid);
                }

                // Revert old inventory quantities and remove related batches
                $batchItemIds = $invoice->items->pluck('id')->toArray();

                foreach ($invoice->items as $oldItem) {
                    $inventory = Inventory::find($oldItem->inventory_id);
                    if ($inventory) {
                        $inventory->decrement('quantity', $oldItem->quantity);
                    }
                }

                // Only delete purchase batches if still unused (quantity equal original amount)
                $affectedBatches = ProductBatch::whereIn('invoice_item_id', $batchItemIds)->get();
                foreach ($affectedBatches as $batch) {
                    if ($batch->quantity < 0) {
                        throw new \Exception("لا يمكن تعديل الفاتورة: توجد عملية بيع على دفعة من المنتج '{$batch->inventory->product_name}'.");
                    }
                    // If partial quantity was consumed, we avoid auto-delete to preserve data integrity
                    if ($batch->quantity == 0) {
                        $batch->delete();
                    } else {
                        // set to 0 then delete to be safe
                        $batch->delete();
                    }
                }

                // Delete old items
                $invoice->items()->delete();

                // Calculate new total
                $total = 0;
                foreach ($request->items as $item) {
                    $total += $item['quantity'] * $item['price'];
                }

                $paidAmount = $request->paid ?? 0;

                // Update invoice
                $invoice->update([
                    'supplier_id' => $request->supplier_id,
                    'total' => $total,
                    'paid' => $paidAmount,
                    'due_date' => $request->due_date,
                    'status' => $request->status,
                ]);

                // Create new items and update inventory
                foreach ($request->items as $item) {
                    $invoiceItem = InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'inventory_id' => $item['inventory_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'total' => $item['quantity'] * $item['price'],
                    ]);

                    // Update inventory quantity and current prices
                    $inventory = Inventory::find($item['inventory_id']);
                    if ($inventory) {
                        $inventory->purchase_price = $item['price'];
                        if (isset($item['selling_price'])) {
                            $inventory->selling_price = $item['selling_price'];
                        }
                        if (isset($item['wholesale_price'])) {
                            $inventory->wholesale_price = $item['wholesale_price'];
                        }
                        $inventory->increment('quantity', $item['quantity']);
                        $inventory->save();
                    }

                    ProductBatch::create([
                        'inventory_id' => $item['inventory_id'],
                        'invoice_item_id' => $invoiceItem->id,
                        'quantity' => $item['quantity'],
                        'purchase_price' => $item['price'],
                        'production_date' => $item['production_date'] ?? null,
                        'expiry_date' => $item['expiry_date'] ?? null,
                        'batch_number' => $item['batch_number'] ?? null,
                    ]);
                }

                // Update new supplier balance
                $newSupplier = Supplier::find($request->supplier_id);
                if ($newSupplier) {
                    $newSupplier->increment('balance', $total - $paidAmount);
                }
            });
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'فشل في تحديث الفاتورة: ' . $e->getMessage()]);
        }

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        // Ensure the invoice's supplier belongs to the user's shop
        if ($invoice->supplier->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        DB::transaction(function () use ($invoice) {
            // Revert supplier balance
            $supplier = $invoice->supplier;
            if ($supplier) {
                $supplier->decrement('balance', $invoice->total - $invoice->paid);
            }

            // Revert inventory quantities and delete batches
            $invoiceItemIds = $invoice->items->pluck('id')->toArray();

            foreach ($invoice->items as $item) {
                $inventory = Inventory::find($item->inventory_id);
                if ($inventory) {
                    $inventory->decrement('quantity', $item->quantity);
                }
            }

            ProductBatch::whereIn('invoice_item_id', $invoiceItemIds)->delete();
            $invoice->delete();
        });

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    public function print(Invoice $invoice)
    {
        // Ensure the invoice's supplier belongs to the user's shop
        if ($invoice->supplier->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        return view('invoices.print', compact('invoice'));
    }
}
