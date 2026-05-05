<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق من OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .otp-form { max-width: 400px; margin: 100px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="otp-form">
            <h2 class="text-center mb-4">التحقق من البريد الإلكتروني</h2>
            <p class="text-center text-muted">أرسل الكود إلى الإيميل المسجل</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('verify-otp') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="otp" class="form-label">رمز التحقق (6 أرقام)</label>
                    <input type="text" class="form-control text-center" id="otp" name="otp" maxlength="6" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">تحقق</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('register') }}">العودة للتسجيل</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>
