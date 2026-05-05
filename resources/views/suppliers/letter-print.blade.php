@extends("layouts.app")

@section("content")
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="text-center mb-4 no-print">
                <button onclick="window.print()" class="btn btn-primary">طباعة</button>
                <a href="{{ route("suppliers.letters") }}" class="btn btn-secondary">رجوع</a>
                <a href="{{ route("suppliers.letters.all") }}" class="btn btn-info">جميع الخطابات</a>
            </div>
            
            <div class="letter-container" style="border: 2px solid #333; padding: 40px; max-width: 800px; margin: 0 auto; background: white;">
                <div class="text-center mb-5">
                    <h3>شركة الاهلية التجارية</h3>
                    <p>المملكة العربية السعودية - الرياض</p>
                    <p>هاتف: 011-XXXXXXX | فاكس: 011-XXXXXXX</p>
                </div>
                
                <div class="text-left mb-4">
                    <p><strong>التاريخ:</strong> {{ date("Y-m-d") }}</p>
                    <p><strong>رقم الخطاب:</strong> {{ $letterNumber }}</p>
                </div>
                
                <div class="text-center mb-4">
                    <h4>خطاب ايداع بنكي</h4>
                </div>
                
                <div class="mb-4">
                    <p>السادة / {{ $bankAccount->bank_name ?? "البنك" }}</p>
                    <p>{{ $bankAccount->branch_name ?? "" }}</p>
                    <p>المملكة العربية السعودية</p>
                </div>
                
                <div class="mb-4">
                    <p>تحية طيبة وبعد،،،</p>
                    <p>نرجو من سيادتكم التكرم بقبول ايداع مبلغ وقدره:</p>
                </div>
                
                <div class="text-center mb-4" style="border: 2px solid #333; padding: 20px;">
                    <h3>{{ number_format($amount, 2) }} ريال</h3>
                    <p>({{ App\Helpers\ArabicHelper::convertToArabic($amount) }})</p>
                </div>
                
                <div class="mb-4">
                    <p>في حساب السيد / {{ $supplier->name }}</p>
                    <p>رقم الحساب: {{ $bankAccount->account_number ?? "-" }}</p>
                    <p>IBAN: {{ $bankAccount->iban ?? "-" }}</p>
                    @if($bankAccount->swift_code)
                    <p>كود SWIFT: {{ $bankAccount->swift_code }}</p>
                    @endif
                </div>
                
                <div class="mb-4">
                    <p>وذلك سدادا لمستحقاته عن التعاملات التجارية بيننا.</p>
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
@media print {
    .no-print {
        display: none !important;
    }
    body {
        background: white !important;
    }
    .letter-container {
        border: none !important;
    }
}
</style>
@endsection
