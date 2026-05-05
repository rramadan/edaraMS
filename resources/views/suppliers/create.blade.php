@extends("layouts.app")

@section("content")
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">إضافة مورد جديد</div>
                <div class="card-body">
                    <form action="{{ route("suppliers.store") }}" method="POST">
                        @csrf
                        
                        <h5 class="mb-3">المعلومات الأساسية</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">الاسم <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">الهاتف</label>
                                    <input type="text" class="form-control" id="phone" name="phone">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address">العنوان</label>
                                    <input type="text" class="form-control" id="address" name="address">
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        <h5 class="mb-3">💳 البيانات البنكية للمورد</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_name">اسم البنك</label>
                                    <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="مثال: البنك الأهلي">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_name">اسم الفرع</label>
                                    <input type="text" class="form-control" id="branch_name" name="branch_name" placeholder="مثال: فرع الرياض">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="account_number">رقم الحساب البنكي</label>
                                    <input type="text" class="form-control" id="account_number" name="account_number" placeholder="مثال: 1234567890">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="iban">رقم IBAN</label>
                                    <input type="text" class="form-control" id="iban" name="iban" placeholder="مثال: SA1234567890123456789012">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="account_holder_name">اسم صاحب الحساب</label>
                                    <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" placeholder="اسم المورد كما في البنك">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="swift_code">كود SWIFT</label>
                                    <input type="text" class="form-control" id="swift_code" name="swift_code" placeholder="مثال: ABSAEGRI">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currency">عملة الحساب</label>
                                    <select class="form-control" id="currency" name="currency">
                                        <option value="SAR" selected>ريال سعودي (SAR)</option>
                                        <option value="USD">دولار أمريكي (USD)</option>
                                        <option value="EUR">يورو (EUR)</option>
                                        <option value="GBP">جنيه إسترليني (GBP)</option>
                                        <option value="AED">درهم إماراتي (AED)</option>
                                        <option value="EGP">جنيه مصري (EGP)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_notes">ملاحظات</label>
                                    <textarea class="form-control" id="bank_notes" name="bank_notes" rows="1"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">إضافة المورد</button>
                            <a href="{{ route("suppliers.index") }}" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
