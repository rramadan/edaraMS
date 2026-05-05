<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل محل جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .register-form { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-form">
            <h2 class="text-center mb-4">تسجيل محل تجاري جديد</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="business_name" class="form-label">اسم النشاط التجاري *</label>
                        <input type="text" class="form-control" id="business_name" name="business_name" value="{{ old('business_name') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="activity_type" class="form-label">نوع النشاط *</label>
                        <select class="form-select" id="activity_type" name="activity_type" required>
                            <option value="">اختر النوع</option>
                            <option value="food" {{ old('activity_type') == 'food' ? 'selected' : '' }}>مواد غذائية</option>
                            <option value="spices" {{ old('activity_type') == 'spices' ? 'selected' : '' }}>عطارة</option>
                            <option value="feed" {{ old('activity_type') == 'feed' ? 'selected' : '' }}>أعلاف</option>
                            <option value="other" {{ old('activity_type') == 'other' ? 'selected' : '' }}>نشاط آخر</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="owner_name" class="form-label">اسم المالك *</label>
                    <input type="text" class="form-control" id="owner_name" name="owner_name" value="{{ old('owner_name') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">رقم الهاتف *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني *</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">كلمة المرور *</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label">تأكيد كلمة المرور *</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="governorate" class="form-label">المحافظة *</label>
                        <input type="text" class="form-control" id="governorate" name="governorate" value="{{ old('governorate') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="city" class="form-label">المدينة *</label>
                        <input type="text" class="form-control" id="city" name="city" value="{{ old('city') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="main_store_name" class="form-label">اسم المحل الرئيسي *</label>
                    <input type="text" class="form-control" id="main_store_name" name="main_store_name" value="{{ old('main_store_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">هل يوجد فروع؟ *</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="has_branches" id="has_branches_no" value="0" {{ old('has_branches', 0) == 0 ? 'checked' : '' }}>
                        <label class="form-check-label" for="has_branches_no">لا</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="has_branches" id="has_branches_yes" value="1" {{ old('has_branches') == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="has_branches_yes">نعم</label>
                    </div>
                </div>

                <div id="branches-section" class="mb-3" style="display: none;">
                    <h5>الفروع الإضافية</h5>
                    <div id="branches-container">
                        <!-- Branch fields will be added here dynamically -->
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" id="add-branch-btn">إضافة فرع</button>
                </div>

                <button type="submit" class="btn btn-primary w-100">إنشاء الحساب</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">لديك حساب بالفعل؟ تسجيل الدخول</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hasBranchesYes = document.getElementById('has_branches_yes');
            const hasBranchesNo = document.getElementById('has_branches_no');
            const branchesSection = document.getElementById('branches-section');
            const addBranchBtn = document.getElementById('add-branch-btn');
            const branchesContainer = document.getElementById('branches-container');

            function toggleBranchesSection() {
                if (hasBranchesYes.checked) {
                    branchesSection.style.display = 'block';
                } else {
                    branchesSection.style.display = 'none';
                    branchesContainer.innerHTML = ''; // Clear branches when no is selected
                }
            }

            hasBranchesYes.addEventListener('change', toggleBranchesSection);
            hasBranchesNo.addEventListener('change', toggleBranchesSection);

            addBranchBtn.addEventListener('click', function() {
                const branchIndex = branchesContainer.children.length;
                const branchDiv = document.createElement('div');
                branchDiv.className = 'branch-item border p-3 mb-3 rounded';
                branchDiv.innerHTML = `
                    <h6>فرع ${branchIndex + 1}</h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">اسم الفرع *</label>
                            <input type="text" class="form-control" name="branches[${branchIndex}][name]" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="tel" class="form-control" name="branches[${branchIndex}][phone]">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">العنوان</label>
                            <input type="text" class="form-control" name="branches[${branchIndex}][address]">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">المدينة</label>
                            <input type="text" class="form-control" name="branches[${branchIndex}][city]">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">المحافظة</label>
                        <input type="text" class="form-control" name="branches[${branchIndex}][governorate]">
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-branch-btn">حذف الفرع</button>
                `;
                branchesContainer.appendChild(branchDiv);

                // Add event listener to remove button
                branchDiv.querySelector('.remove-branch-btn').addEventListener('click', function() {
                    branchesContainer.removeChild(branchDiv);
                    updateBranchIndices();
                });
            });

            function updateBranchIndices() {
                const branchItems = branchesContainer.querySelectorAll('.branch-item');
                branchItems.forEach((item, index) => {
                    item.querySelector('h6').textContent = `فرع ${index + 1}`;
                    const inputs = item.querySelectorAll('input');
                    inputs.forEach(input => {
                        const name = input.name.replace(/\[\d+\]/, `[${index}]`);
                        input.name = name;
                    });
                });
            }
        });
    </script>
</body>
</html>
