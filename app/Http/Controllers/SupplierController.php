<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierBankAccount;
use App\Models\SupplierCashCollection;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->is_owner) {
            $suppliers = Supplier::whereHas("shop", function($q) {
                $q->where("user_id", Auth::id());
            })->paginate(10);
        } else {
            $suppliers = Supplier::where("shop_id", Auth::user()->shop_id)->paginate(10);
        }
        return view("suppliers.index", compact("suppliers"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("suppliers.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "phone" => "nullable|string|max:20",
            "address" => "nullable|string",
            "email" => "nullable|email|unique:suppliers,email",
        ], [
            "name.required" => "حقل الاسم مطلوب",
            "email.unique" => "البريد الإلكتروني مستخدم من قبل",
        ]);

        $shopId = Auth::user()->shop_id;
        if (!$shopId && Auth::user()->is_owner) {
            $shop = Shop::where("user_id", Auth::id())->first();
            if ($shop) {
                $shopId = $shop->id;
            } else {
                return redirect()->back()->withErrors(["error" => "لا يمكن إضافة مورد بدون محل. يرجى إنشاء محل أولاً."])->withInput();
            }
        }

        try {
            $supplier = Supplier::create([
                "name" => $request->name,
                "phone" => $request->phone,
                "address" => $request->address,
                "email" => $request->email,
                "shop_id" => $shopId,
            ]);

            // Save bank account data if provided
            if ($request->filled("bank_name")) {
                try {
                    SupplierBankAccount::create([
                        "supplier_id" => $supplier->id,
                        "bank_name" => $request->bank_name,
                        "branch_name" => $request->branch_name,
                        "account_number" => $request->account_number,
                        "iban" => $request->iban,
                        "account_holder_name" => $request->account_holder_name,
                        "swift_code" => $request->swift_code,
                        "currency" => $request->currency ?? "SAR",
                        "notes" => $request->bank_notes,
                    ]);
                } catch (\Exception $e) {
                    // Log error but don't fail the supplier creation
                    \Log::error("Error saving bank account: " . $e->getMessage());
                }
            }

            return redirect()->route("suppliers.index")->with("success", "تم إضافة المورد بنجاح");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(["error" => "حدث خطأ أثناء إضافة المورد: " . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        // Ensure supplier belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $invoices = $supplier->invoices()->paginate(10);
        $bankAccounts = $supplier->bankAccounts;

        // Calculate debt statistics and include cash collections
        $totalPurchases = $supplier->invoices()->sum("total");
        $totalPaid = $supplier->invoices()->sum("paid");
        $totalCashCollections = $supplier->cashCollections()->sum("amount");
        $netDebt = $supplier->balance;
        $cashCollections = $supplier->cashCollections()->latest()->take(5)->get();

        return view("suppliers.show", compact("supplier", "invoices", "bankAccounts", "totalPurchases", "totalPaid", "totalCashCollections", "netDebt", "cashCollections"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        // Ensure supplier belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $bankAccounts = $supplier->bankAccounts;

        return view("suppliers.edit", compact("supplier", "bankAccounts"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        // Ensure supplier belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $request->validate([
            "name" => "required|string|max:255",
            "phone" => "nullable|string|max:20",
            "address" => "nullable|string",
            "email" => "nullable|email|unique:suppliers,email," . $supplier->id,
        ]);

        $supplier->update([
            "name" => $request->name,
            "phone" => $request->phone,
            "address" => $request->address,
            "email" => $request->email,
        ]);

        // Update or create bank account
        if ($request->has("bank_name") && $request->bank_name) {
            $bankAccount = $supplier->bankAccounts()->first();
            if ($bankAccount) {
                $bankAccount->update([
                    "bank_name" => $request->bank_name,
                    "branch_name" => $request->branch_name,
                    "account_number" => $request->account_number,
                    "iban" => $request->iban,
                    "account_holder_name" => $request->account_holder_name,
                    "swift_code" => $request->swift_code,
                    "currency" => $request->currency ?? "SAR",
                    "notes" => $request->bank_notes,
                ]);
            } else {
                SupplierBankAccount::create([
                    "supplier_id" => $supplier->id,
                    "bank_name" => $request->bank_name,
                    "branch_name" => $request->branch_name,
                    "account_number" => $request->account_number,
                    "iban" => $request->iban,
                    "account_holder_name" => $request->account_holder_name,
                    "swift_code" => $request->swift_code,
                    "currency" => $request->currency ?? "SAR",
                    "notes" => $request->bank_notes,
                ]);
            }
        }

        return redirect()->route("suppliers.show", $supplier)->with("success", "تم تحديث المورد بنجاح");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        // Ensure supplier belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $supplier->delete();

        return redirect()->route("suppliers.index")->with("success", "تم حذف المورد بنجاح");
    }

    /**
     * Show form for adding cash collection.
     */
    public function addCashCollection(Supplier $supplier)
    {
        // Ensure supplier belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $branches = \App\Models\Branch::where("shop_id", $supplier->shop_id)->get();

        return view("suppliers.add-cash-collection", compact("supplier", "branches"));
    }

    /**
     * Store cash collection.
     */
    public function storeCashCollection(Request $request, Supplier $supplier)
    {
        // Ensure supplier belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $request->validate([
            "amount" => "required|numeric|min:0.01",
            "collection_date" => "required|date",
            "branch_id" => "required|exists:branches,id",
            "payer_name" => "required|string|max:255",
        ]);

        $employee = Auth::user()->employee;

            $collection = SupplierCashCollection::create([
                "supplier_id" => $supplier->id,
                "shop_id" => $supplier->shop_id,
                "employee_id" => $employee->id,
                "branch_id" => $request->branch_id,
            "amount" => $request->amount,
            "collection_date" => $request->collection_date,
            "payer_name" => $request->payer_name,
            "notes" => $request->notes,
        ]);

        // Update supplier balance
        $newBalance = $supplier->balance - $request->amount;
        $supplier->update(["balance" => $newBalance]);

        // Update invoice paid amounts
        $remainingAmount = $request->amount;
        $unpaidInvoices = $supplier->invoices()->where("status", "unpaid")->orderBy("due_date")->get();

        foreach ($unpaidInvoices as $invoice) {
            if ($remainingAmount <= 0) break;

            $amountToPay = min($remainingAmount, $invoice->total - $invoice->paid);
            $invoice->paid += $amountToPay;
            
            if ($invoice->paid >= $invoice->total) {
                $invoice->status = "paid";
            }
            
            $invoice->save();
            $remainingAmount -= $amountToPay;
        }

        $collectionDate = $request->collection_date;
        $payerName = $request->payer_name;

        return redirect()->route("suppliers.print-cash-collection", [$supplier, $collection])->with("success", "تم إضافة التحصيل النقدي بنجاح");
    }

    /**
     * Display all cash collections for the supplier.
     */
    public function cashCollections(Supplier $supplier)
    {
        // Ensure supplier belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $cashCollections = $supplier->cashCollections()->paginate(10);

        return view("suppliers.cash-collections", compact("supplier", "cashCollections"));
    }

    /**
     * Print a specific cash collection receipt.
     */
    public function printCashCollectionReceipt(SupplierCashCollection $collection)
    {
        // Ensure collection belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($collection->supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($collection->supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $supplier = $collection->supplier;
        $collectedAmount = $collection->amount;
        $payerName = $collection->payer_name;
        $branchName = $collection->branch->name;
        $employeeName = $collection->employee->user->name;
        $collectionDate = $collection->collection_date;

        return view("suppliers.print", compact("supplier", "collectedAmount", "payerName", "branchName", "employeeName", "collectionDate"));
    }

    /**
     * Print cash collection form.
     */
    public function printCashCollection(Request $request, Supplier $supplier)
    {
        if ($request->isMethod("post")) {
            $request->validate([
                "amount" => "required|numeric|min:0.01",
                "collection_date" => "required|date",
                "branch_id" => "required|exists:branches,id",
                "payer_name" => "required|string|max:255",
            ]);

            $employee = Auth::user()->employee;

            $collection = SupplierCashCollection::create([
            "supplier_id" => $supplier->id,
            "shop_id" => $supplier->shop_id,
            "employee_id" => $employee->id,
            "branch_id" => $request->branch_id,
                "amount" => $request->amount,
                "collection_date" => $request->collection_date,
                "payer_name" => $request->payer_name,
                "notes" => $request->notes,
            ]);

            // Update supplier balance
            $newBalance = $supplier->balance - $request->amount;
            $supplier->update(["balance" => $newBalance]);

            // Update invoice paid amounts
            $remainingAmount = $request->amount;
            $unpaidInvoices = $supplier->invoices()->where("status", "unpaid")->orderBy("due_date")->get();

            foreach ($unpaidInvoices as $invoice) {
                if ($remainingAmount <= 0) break;

                $amountToPay = min($remainingAmount, $invoice->total - $invoice->paid);
                $invoice->paid += $amountToPay;
                
                if ($invoice->paid >= $invoice->total) {
                    $invoice->status = "paid";
                }
                
                $invoice->save();
                $remainingAmount -= $amountToPay;
            }

            return redirect()->route("suppliers.print-cash-collection-receipt", $collection);
        }

        $branches = \App\Models\Branch::where("shop_id", $supplier->shop_id)->get();
        return view("suppliers.print-cash-collection", compact("supplier", "branches"));
    }

    /**
     * Delete a specific cash collection.
     */
    public function deleteCashCollection(SupplierCashCollection $collection)
    {
        // Ensure collection belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($collection->supplier->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($collection->supplier->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        // Update supplier balance by adding back the collected amount
        $supplier = $collection->supplier;
        $newBalance = $supplier->balance + $collection->amount;
        $supplier->update(["balance" => $newBalance]);

        $collection->delete();

        return redirect()->route("suppliers.cash-collections", $supplier)->with("success", "تم حذف التحصيل النقدي بنجاح");
    }
}
