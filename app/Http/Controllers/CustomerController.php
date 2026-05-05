<?php

namespace App\Http\Controllers;

use App\Models\CashCollection;
use App\Models\Customer;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->is_owner) {
            $customers = Customer::whereHas('shop', function($q) {
                $q->where('user_id', Auth::id());
            })->paginate(10);
        } else {
            $customers = Customer::where('shop_id', Auth::user()->shop_id)->paginate(10);
        }
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:retail,wholesale',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'email' => 'nullable|email|unique:customers,email',
            'credit_limit' => 'nullable|numeric|min:0|max:999999999.99',
        ]);

        $shopId = Auth::user()->shop_id;
        if (!$shopId && Auth::user()->is_owner) {
            $shop = Shop::where('user_id', Auth::id())->first();
            if ($shop) {
                $shopId = $shop->id;
            } else {
                return redirect()->back()->withErrors(['error' => 'لا يمكن إضافة عميل بدون محل. يرجى إنشاء محل أولاً.']);
            }
        }

        Customer::create([
            'name' => $request->name,
            'type' => $request->type,
            'phone' => $request->phone,
            'address' => $request->address,
            'email' => $request->email,
            'credit_limit' => $request->credit_limit ?? 0,
            'shop_id' => $shopId,
        ]);

        return redirect()->route('customers.index')->with('success', 'تم إضافة العميل بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        // Ensure customer belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }
        $invoices = $customer->invoices()->paginate(10);
        return view('customers.show', compact('customer', 'invoices'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        // Ensure customer belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        // Ensure customer belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:retail,wholesale',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'credit_limit' => 'nullable|numeric|min:0|max:999999999.99',
        ]);

        $customer->update($request->only(['name', 'type', 'phone', 'address', 'email', 'credit_limit']));

        return redirect()->route('customers.index')->with('success', 'تم تحديث العميل بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        // Ensure customer belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'تم حذف العميل بنجاح');
    }

    /**
     * Print cash collection receipt for the customer.
     */
    public function printCashCollection(Request $request, Customer $customer)
    {
        // Ensure customer belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        // Validate the collected amount and payer name
        $request->validate([
            'collected_amount' => 'required|numeric|min:0.01|max:' . $customer->balance,
            'payer_name' => 'required|string|max:255',
        ]);

        $collectedAmount = $request->collected_amount;
        $payerName = $request->payer_name;

        // Get current user and related data
        $user = Auth::user();
        $employee = $user->employee;
        $branch = $employee->branch;
        $branchName = $branch->name;
        $employeeName = $user->name;
        $collectionDate = now()->toDateString();

        // Save to cash_collections table
        CashCollection::create([
            'customer_id' => $customer->id,
            'shop_id' => $customer->shop_id,
            'branch_id' => $branch->id,
            'employee_id' => $employee->id,
            'amount' => $collectedAmount,
            'payer_name' => $payerName,
            'collection_date' => $collectionDate,
        ]);

        // Update balance by subtracting the collected amount
        $newBalance = $customer->balance - $collectedAmount;
        $customer->update(['balance' => $newBalance]);

        return view('customers.print', compact('customer', 'collectedAmount', 'payerName', 'branchName', 'employeeName', 'collectionDate'));
    }

    /**
     * Display all cash collections for the customer.
     */
    public function cashCollections(Customer $customer)
    {
        // Ensure customer belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $cashCollections = $customer->cashCollections()->paginate(10);

        return view('customers.cash-collections', compact('customer', 'cashCollections'));
    }

    /**
     * Print a specific cash collection receipt.
     */
    public function printCashCollectionReceipt(CashCollection $collection)
    {
        $collection->load('customer.shop', 'branch', 'employee.user');

        // Ensure collection belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($collection->customer->shop && $collection->customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($collection->customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $customer = $collection->customer;
        $collectedAmount = $collection->amount;
        $payerName = $collection->payer_name;
        $branchName = $collection->branch->name;
        $employeeName = $collection->employee->user->name;
        $collectionDate = $collection->collection_date;

        return view('customers.print', compact('customer', 'collectedAmount', 'payerName', 'branchName', 'employeeName', 'collectionDate'));
    }

    /**
     * Delete a specific cash collection.
     */
    public function deleteCashCollection(CashCollection $collection)
    {
        // Ensure collection belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($collection->customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($collection->customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        // Update customer balance by adding back the collected amount
        $customer = $collection->customer;
        $newBalance = $customer->balance + $collection->amount;
        $customer->update(['balance' => $newBalance]);

        $collection->delete();

        return redirect()->route('customers.cash-collections', $customer)->with('success', 'تم حذف التحصيل النقدي بنجاح');
    }

    public function showAccountStatement(Customer $customer)
    {
        // Ensure customer belongs to user's shop
        if (Auth::user()->is_owner) {
            if ($customer->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($customer->shop_id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $salesInvoices = $customer->invoices()->where('status', '!=', 'paid')->orderBy('created_at', 'desc')->get();
        $cashCollections = $customer->cashCollections()->orderBy('collection_date', 'desc')->get();

        $transactions = collect();

        // Add unpaid invoices as debit
        foreach ($salesInvoices as $invoice) {
$remaining = (float) ($invoice->remaining_balance ?? ($invoice->total ?? 0) - ($invoice->payment_amount ?? 0));
            $transactions->push([
                'date' => $invoice->created_at,
                'description' => 'فاتورة بيع #' . $invoice->invoice_number,
'debit' => $remaining,
                'credit' => 0,
                'type' => 'invoice',
                'ref_id' => $invoice->id,
            ]);
        }

        // Add payments as credit
        foreach ($cashCollections as $payment) {
            $transactions->push([
                'date' => $payment->collection_date,
                'description' => 'تحصيل نقدي ' . ($payment->notes ? '(' . $payment->notes . ')' : ''),
                'debit' => 0,
'credit' => (float) ($payment->amount ?? 0),
                'type' => 'payment',
                'ref_id' => $payment->id,
            ]);
        }

$transactions = $transactions->sortBy('date')->values();

        $balance = 0;
        foreach ($transactions as &$transaction) {
            $balance += $transaction['debit'] - $transaction['credit'];
$transaction['balance'] = round($balance, 2);
        }

        return view('customers.account-statement', compact('customer', 'transactions'));
    }
}
