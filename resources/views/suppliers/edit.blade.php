@extends("layouts.app")

@section("content")
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">تعديل المورد</div>
                <div class="card-body">
                    <form action="{{ route("suppliers.update", $supplier->id) }}" method="POST">
                        @csrf
                        @method("PUT")
                        
                        <h5 class="mb-3">المعلومات الأساسية</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">الاسم <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $supplier->name }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">الهاتف</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{ $supplier->phone }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ $supplier->email }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address">العنوان</label>
                                    <input type="text" class="form-control" id="address" name="address" value="{{ $supplier->address }}">
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        <h5 class="mb-3">💳 البيانات البنكية للمورد</h5>
                        @php
                            $bankAccount = $bankAccounts->first();
                        @endphp
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_name">اسم البنك</label>
                                    <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ $bankAccount->bank_name ?? "" }}" placeholder="مثال: البنك الأهلي">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_name">اسم الفرع</label>
                                    <input type="text" class="form-control" id="branch_name" name="branch_name" value="{{ $bankAccount->branch_name ?? "" }}" placeholder="مثال: فرع الرياض">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="account_number">رقم الحساب البنكي</label>
                                    <input type="text" class="form-control" id="account_number" name="account_number" value="{{ $bankAccount->account_number ?? "" }}" placeholder="مثال: 1234567890">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="iban">رقم IBAN</label>
                                    <input type="text" class="form-control" id="iban" name="iban" value="{{ $bankAccount->iban ?? "" }}" placeholder="مثال: SA1234567890123456789012">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="account_holder_name">اسم صاحب الحساب</label>
                                    <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" value="{{ $bankAccount->account_holder_name ?? "" }}" placeholder="اسم المورد كما في البنك">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="swift_code">كود SWIFT</label>
                                    <input type="text" class="form-control" id="swift_code" name="swift_code" value="{{ $bankAccount->swift_code ?? "" }}" placeholder="مثال: ABSAEGRI">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currency">عملة الحساب</label>
                                    <select class="form-control" id="currency" name="currency">
                                        <option value="SAR" {{ ($bankAccount->currency ?? "SAR") == "SAR" ? "selected" : "" }}>ريال سعودي (SAR)</option>
                                        <option value="USD" {{ ($bankAccount->currency ?? "") == "USD" ? "selected" : "" }}>دولار أمريكي (USD)</option>
                                        <option value="EUR" {{ ($bankAccount->currency ?? "") == "EUR" ? "selected" : "" }}>يورو (EUR)</option>
                                        <option value="GBP" {{ ($bankAccount->currency ?? "") == "GBP" ? "selected" : "" }}>جنيه إسترليني (GBP)</option>
                                        <option value="AED" {{ ($bankAccount->currency ?? "") == "AED" ? "selected" : "" }}>درهم إماراتي (AED)</option>
                                        <option value="EGP" {{ ($bankAccount->currency ?? "") == "EGP" ? "selected" : "" }}>جنيه مصري (EGP)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_notes">ملاحظات</label>
                                    <textarea class="form-control" id="bank_notes" name="bank_notes" rows="1">{{ $bankAccount->notes ?? "" }}</textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">تحديث المورد</button>
                            <a href="{{ route("suppliers.index") }}" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
