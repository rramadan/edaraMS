<?php
$content = <<<'PHP'
<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Inventory;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\CashCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
