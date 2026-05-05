@extends("layouts.print")

@section("title", "طباعة الخطاب")

@section("content")
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="text-center mb-4 no-print">
                <button onclick="window.print()" class="btn btn-primary">طباعة</button>
                <a href="{{ route("suppliers.letters") }}" class="btn btn-secondary">إنشاء خطاب آخر</a>
                <a href="{{ route("suppliers.letters.all") }}" class="btn btn-info">جميع الخطابات</a>
            </div>
            
            @php
                $shop = auth()->user()->shop;
                $companyName = $shop?->name ?? 'شركة';
                $companyAddress = $shop?->getSetting('company_address') ?? $shop?->getSetting('address') ?? 'جمهورية مصر العربية';
                $companyPhone = $shop?->getSetting('company_phone') ?? $shop?->getSetting('phone') ?? '01152619377';
            @endphp

            <div class="letter-container">
                <div class="text-center mb-4">
                    <h3>{{ $companyName }}</h3>
                    <p>{{ $companyAddress }}</p>
                    <p>هاتف: {{ $companyPhone }}</p>
                </div>
                
                <div class="text-left mb-4">
                    <p><strong>التاريخ:</strong> {{ date("Y-m-d") }}</p>
                    <p><strong>رقم الخطاب:</strong> {{ $letter->letter_number }}</p>
                </div>
                
                <div class="text-center mb-4">
                    <h4>خطاب إيداع بنكي</h4>
                </div>
                
                <div class="mb-4">
                    <!--<p>السادة / {{ $letter->bank_name }}</p>-->
                    <p>جمهورية مصر العربية</p>
                </div>
                
                <div class="mb-4">
                    <p>تحية طيبة وبعد،،،</p>
                    <p>نرجو من سيادتكم التكرم بقبول إيداع المبالغ الموضحة أدناه في الحسابات التالية:</p>
                </div>
                
                <!-- Suppliers Table -->
                <div class="mb-4">
                    <table class="table table-bordered" style="width: 100%; text-align: center;">
                        <thead>
                            <tr>
                                <th style="background-color: #f5f5f5; padding: 10px;">اسم المورد</th>
                                <th style="background-color: #f5f5f5; padding: 10px;">اسم البنك</th>
                                <th style="background-color: #f5f5f5; padding: 10px;">رقم الحساب</th>
                                <th style="background-color: #f5f5f5; padding: 10px;">مبلغ الإيداع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($letter->letterSuppliers as $letterSupplier)
                            @php
                                $bankAccount = $letterSupplier->supplier->bankAccounts->first();
                            @endphp
                            <tr>
                                <td style="padding: 10px;">{{ $letterSupplier->supplier->name }}</td>
                                <td style="padding: 10px;">{{ $bankAccount->bank_name ?? '-' }}</td>
                                <td style="padding: 10px;">{{ $bankAccount->account_number ?? '-' }}</td>
                                <td style="padding: 10px;">{{ number_format($letterSupplier->deposit_amount, 2) }} جنية مصرى</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Total Amount -->
                <div class="text-center mb-4" style="border: 2px solid #333; padding: 20px;">
                    <h4>إجمالي المبلغ: {{ number_format($letter->total_amount, 2) }} جنية مصرى</h4>
                    <p>({{ App\Helpers\ArabicHelper::convertToArabic($letter->total_amount) }})</p>
                </div>
                
                @if($letter->notes)
                <div class="mb-4">
                    <p><strong>ملاحظات:</strong> {{ $letter->notes }}</p>
                </div>
                @endif
                
                <div class="mb-4">
                    <p>وذلك سدادًا لمستحقاتهم لدينا.</p>
                </div>
                
                <div class="mt-5">
                    <p>وتفضلوا بقبول فائق الاحترام،،،</p>
                </div>
                
                <div class="mt-5">
                    <p><strong>الاسم:</strong> ___________________</p>
                    <p><strong>التوقيع:</strong> ___________________</p>
                    <p><strong>الختم:</strong> ___________________</p>
                </div>
            </div>
            
            <div class="text-center mt-4 no-print">
                <button onclick="window.print()" class="btn btn-primary">طباعة</button>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: #ffffff;
        color: #000000;
        font-family: 'Arial', sans-serif;
    }

    .letter-container {
        border: 1px solid #333;
        padding: 10px;
        max-width: 76mm;
        width: 100%;
        margin: 0 auto;
        background: white;
        box-sizing: border-box;
        font-size: 12px;
    }

    .letter-container h3,
    .letter-container h4,
    .letter-container p,
    .letter-container td,
    .letter-container th {
        font-size: 12px;
    }

    .letter-container table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    .letter-container th,
    .letter-container td {
        border: 1px solid #333;
        padding: 6px 5px;
    }

    @media print {
        @page {
            size: 80mm auto;
            margin: 4mm;
        }

        html, body {
            width: 80mm;
            min-height: auto;
            margin: 0;
            padding: 0;
            background: white !important;
            color: #000 !important;
        }

        .no-print {
            display: none !important;
        }

        .print-container,
        .letter-container {
            width: 100% !important;
            max-width: 80mm !important;
            margin: 0 auto !important;
            box-shadow: none !important;
            border: none !important;
            padding: 8px !important;
        }

        .letter-container {
            page-break-after: always;
        }

        .letter-container th,
        .letter-container td {
            padding: 4px 4px !important;
        }
    }
</style>
@endsection
