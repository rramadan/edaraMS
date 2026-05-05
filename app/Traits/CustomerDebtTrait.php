<?php

namespace App\Traits;

use App\Models\SalesInvoice;
use App\Models\CashCollection;

trait CustomerDebtTrait
{
    public function getDebtAttribute()
    {
        return $this->balance;
    }

    public function getComputedDebtAttribute()
    {
        // Verify balance with actual calculations
        $unpaidInvoicesTotal = SalesInvoice::where('customer_id', $this->id)
            ->where('status', '!=', 'paid')
            ->sum(DB::raw('COALESCE(remaining_balance, total - COALESCE(payment_amount, 0))'));

        $paymentsTotal = CashCollection::where('customer_id', $this->id)->sum('amount');

        // Note: This assumes payments are only for prior debt; adjust if payments link to specific invoices
        return $unpaidInvoicesTotal; // Rely on balance for now, use this for sync if needed
    }

    public function getUnpaidInvoices()
    {
        return SalesInvoice::where('customer_id', $this->id)
            ->where('status', '!=', 'paid')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'invoice_number', 'created_at', 'total', 'payment_amount', 'remaining_balance']);
    }

    public function getUnpaidInvoicesCount()
    {
        return SalesInvoice::where('customer_id', $this->id)
            ->where('status', '!=', 'paid')
            ->count();
    }

    public function getLastSaleAttribute()
    {
        $last = SalesInvoice::where('customer_id', $this->id)
            ->latest('created_at')
            ->first();

        return $last ? $last->created_at->format('Y-m-d') : null;
    }

    public function willExceedCreditLimit($newDebtAmount)
    {
        return ($this->debt + $newDebtAmount) > $this->credit_limit;
    }

    public function syncBalance()
    {
        $computedDebt = $this->getComputedDebtAttribute();
        $this->update(['balance' => $computedDebt]);
        return $computedDebt;
    }
}

