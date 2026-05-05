<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierBankAccount;
use App\Models\SupplierLetter;
use App\Models\LetterSupplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception;

class SupplierLetterController extends Controller
{
    /**
     * Display the letter creation form with all suppliers.
     */
    public function index()
    {
        if (Auth::user()->is_owner) {
            $suppliers = Supplier::whereHas("shop", function($q) {
                $q->where("user_id", Auth::id());
            })->with("bankAccounts")->get();
        } else {
            $suppliers = Supplier::where("shop_id", Auth::user()->shop_id)->with("bankAccounts")->get();
        }

        return view("suppliers.letters", compact("suppliers"));
    }

    /**
     * Get supplier data via AJAX (for dropdown selection).
     */
    public function getSupplierData(Request $request)
    {
        $supplierId = $request->supplier_id;
        
        $supplier = Supplier::with("bankAccounts")->findOrFail($supplierId);
        
        // Calculate net debt
        $totalPurchases = $supplier->invoices()->sum("total");
        $totalPaid = $supplier->invoices()->sum("paid");
        $netDebt = $totalPurchases - $totalPaid;
        
        return response()->json([
            "supplier" => $supplier,
            "bankAccounts" => $supplier->bankAccounts,
            "netDebt" => $netDebt,
        ]);
    }

    /**
     * Get all suppliers grouped by bank.
     */
    public function getSuppliersByBank()
    {
        if (Auth::user()->is_owner) {
            $suppliers = Supplier::whereHas("shop", function($q) {
                $q->where("user_id", Auth::id());
            })->with(["bankAccounts", "invoices"])->get();
        } else {
            $suppliers = Supplier::where("shop_id", Auth::user()->shop_id)->with(["bankAccounts", "invoices"])->get();
        }

        // Group by bank
        $grouped = [];
        foreach ($suppliers as $supplier) {
            $bankAccount = $supplier->bankAccounts->first();
            $bankName = $bankAccount ? $bankAccount->bank_name : 'بدون حساب';
            
            if (!isset($grouped[$bankName])) {
                $grouped[$bankName] = [];
            }
            
            // Calculate net debt
            $totalPurchases = $supplier->invoices->sum("total");
            $totalPaid = $supplier->invoices->sum("paid");
            $netDebt = $totalPurchases - $totalPaid;
            
            $grouped[$bankName][] = [
                "id" => $supplier->id,
                "name" => $supplier->name,
                "bankAccount" => $bankAccount,
                "netDebt" => $netDebt,
            ];
        }

        return response()->json($grouped);
    }

    /**
     * Store a newly created combined letter.
     */
    public function store(Request $request)
    {
        try {
            // Handle suppliers data from FormData as JSON string  
            $suppliersInput = $request->input('suppliers');
            
            // If it's a string containing '[', it's likely JSON encoded array
            if (is_string($suppliersInput) && strpos($suppliersInput, '[') !== false) {
                $decoded = json_decode($suppliersInput, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    // Set for validation
                    $_POST['suppliers'] = $decoded;
                } else {
                    throw new \Exception('Invalid suppliers data format');
                }
            }
            
            // Validate after potential decode
            $request->validate([
                "suppliers" => "required|array|min:1",
                "suppliers.*.supplier_id" => "required|exists:suppliers,id",
                "suppliers.*.deposit_amount" => "required|numeric|min:0.01",
                "bank_name" => "nullable|string",
            ], [
                "suppliers.required" => "يجب إضافة مورد واحد على الأقل",
                "suppliers.*.deposit_amount.required" => "مبلغ الإيداع مطلوب لكل مورد",
            ]);

            $suppliersData = $request->suppliers;
            $totalAmount = array_sum(array_column($suppliersData, 'deposit_amount'));
            
            // Generate letter number
            $letterNumber = "LET-" . date("Ymd") . "-" . Str::random(6);

            // Create the letter
            $letter = SupplierLetter::create([
                "supplier_id" => null, // Combined letter - no single supplier
                "total_amount" => $totalAmount,
                "letter_number" => $letterNumber,
                "created_by" => Auth::id(),
                "notes" => $request->notes,
                "status" => "draft",
                "bank_name" => $request->bank_name,
            ]);

            // Add suppliers to the letter
            foreach ($suppliersData as $supplierData) {
                LetterSupplier::create([
                    "letter_id" => $letter->id,
                    "supplier_id" => $supplierData['supplier_id'],
                    "deposit_amount" => $supplierData['deposit_amount'],
                    "reason" => $supplierData['reason'] ?? null,
                ]);
            }

            // Load relationships for printing
            $letter->load('letterSuppliers.supplier.bankAccounts');

            // Return JSON for AJAX request
            return response()->json([
                "success" => true,
                "letter_id" => $letter->id,
                "letter_number" => $letterNumber,
                "redirect" => route("suppliers.letters.print", $letter->id)
            ]);
            
        } catch (Exception $e) {
            // Return error as JSON for AJAX
            return response()->json([
                "success" => false,
                "error" => $e->getMessage(),
                "line" => $e->getLine(),
                "file" => basename($e->getFile()),
            ], 500);
        }
    }

    /**
     * Store the old way (single or multiple separate letters).
     */
    public function storeOld(Request $request)
    {
        $request->validate([
            "supplier_ids" => "required|array|min:1",
            "supplier_ids.*" => "exists:suppliers,id",
            "amount" => "required|numeric|min:0.01",
        ]);

        $supplierIds = $request->supplier_ids;
        $amount = $request->amount;
        
        $suppliers = Supplier::whereIn("id", $supplierIds)->with("bankAccounts")->get();
        $letterNumber = "LET-" . date("Ymd") . "-" . Str::random(6);

        if (count($supplierIds) === 1) {
            $supplier = $suppliers->first();
            $bankAccount = $supplier->bankAccounts()->first();

            $letter = SupplierLetter::create([
                "supplier_id" => $supplier->id,
                "total_amount" => $amount,
                "letter_number" => $letterNumber,
                "created_by" => Auth::id(),
                "notes" => $request->notes,
                "status" => "draft",
            ]);

            return view("suppliers.letter-print", compact("letter", "supplier", "bankAccount", "amount", "letterNumber"));
        }

        $letters = [];
        $amountPerSupplier = $amount / count($supplierIds);
        
        foreach ($suppliers as $supplier) {
            $letter = SupplierLetter::create([
                "supplier_id" => $supplier->id,
                "total_amount" => $amountPerSupplier,
                "letter_number" => $letterNumber . "-" . $supplier->id,
                "created_by" => Auth::id(),
                "notes" => $request->notes,
                "status" => "draft",
            ]);
            $letters[] = $letter;
        }

        return view("suppliers.letters-print", compact("letters", "suppliers", "amount", "letterNumber"));
    }

    public function show(string $id)
    {
        $letter = SupplierLetter::with("supplier")->findOrFail($id);
        
        if (Auth::user()->is_owner) {
            if ($letter->supplier && $letter->supplier->shop->user_id !== Auth::id()) abort(403);
        } else {
            if ($letter->supplier && $letter->supplier->shop_id !== Auth::user()->shop_id) abort(403);
        }

        $supplier = $letter->supplier;
        $bankAccount = $supplier ? $supplier->bankAccounts()->first() : null;
        $amount = $letter->total_amount;
        $letterNumber = $letter->letter_number;

        return view("suppliers.letter-print", compact("letter", "supplier", "bankAccount", "amount", "letterNumber"));
    }

    public function update(Request $request, string $id)
    {
        $letter = SupplierLetter::findOrFail($id);
        
        if (Auth::user()->is_owner) {
            if ($letter->supplier && $letter->supplier->shop->user_id !== Auth::id()) abort(403);
        } else {
            if ($letter->supplier && $letter->supplier->shop_id !== Auth::user()->shop_id) abort(403);
        }

        $request->validate(["status" => "required|in:draft,printed,archived,deposited"]);
        $letter->update(["status" => $request->status]);

        return redirect()->back()->with("success", "تم تحديث حالة الخطاب بنجاح");
    }

    public function all()
    {
        $letters = SupplierLetter::with("supplier", "letterSuppliers")
            ->whereHas("supplier", function($q) {
                if (Auth::user()->is_owner) {
                    $q->whereHas("shop", function($q2) {
                        $q2->where("user_id", Auth::id());
                    });
                } else {
                    $q->where("shop_id", Auth::user()->shop_id);
                }
            })
            ->orWhereNull("supplier_id") // Include combined letters
            ->orderBy("created_at", "desc")
            ->paginate(20);

        return view("suppliers.all-letters", compact("letters"));
    }

    public function print(string $id)
    {
        $letter = SupplierLetter::with("supplier")->findOrFail($id);
        
        // Check if it's a combined letter (no single supplier)
        if (!$letter->supplier_id) {
            // For combined letters, load suppliers with their bank accounts
            $letter->load('letterSuppliers.supplier.bankAccounts');
            
            // Check if user has access to at least one supplier in the letter
            $hasAccess = false;
            foreach ($letter->letterSuppliers as $ls) {
                if ($ls->supplier) {
                    if (Auth::user()->is_owner) {
                        if ($ls->supplier->shop && $ls->supplier->shop->user_id === Auth::id()) {
                            $hasAccess = true;
                            break;
                        }
                    } else {
                        if ($ls->supplier->shop_id === Auth::user()->shop_id) {
                            $hasAccess = true;
                            break;
                        }
                    }
                }
            }
            
            if (!$hasAccess) {
                abort(403);
            }
            
            $letter->update(["status" => "printed"]);
            return view("suppliers.letter-combined-print", compact("letter"));
        }

        // Single supplier letter - check authorization
        if (Auth::user()->is_owner) {
            if ($letter->supplier && $letter->supplier->shop->user_id !== Auth::id()) abort(403);
        } else {
            if ($letter->supplier && $letter->supplier->shop_id !== Auth::user()->shop_id) abort(403);
        }

        $supplier = $letter->supplier;
        $bankAccount = $supplier ? $supplier->bankAccounts()->first() : null;
        $amount = $letter->total_amount;
        $letterNumber = $letter->letter_number;

        $letter->update(["status" => "printed"]);

        return view("suppliers.letter-print", compact("letter", "supplier", "bankAccount", "amount", "letterNumber"));
    }

    public function destroy(string $id)
    {
        $letter = SupplierLetter::findOrFail($id);
        
        if (Auth::user()->is_owner) {
            if ($letter->supplier && $letter->supplier->shop->user_id !== Auth::id()) abort(403);
        } else {
            if ($letter->supplier && $letter->supplier->shop_id !== Auth::user()->shop_id) abort(403);
        }

        $letter->delete();

        return redirect()->route("suppliers.letters.all")->with("success", "تم حذف الخطاب بنجاح");
    }
}
