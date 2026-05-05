<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>نظام إدارة مبيعات المحلات</title>
  <style>
    body{margin:0;font-family:'Segoe UI',Tahoma,Arial;background:#f7f9fc;color:#222}
    header{background:linear-gradient(135deg,#0d6efd,#20c997);color:#fff;padding:70px 20px;text-align:center}
    header h1{font-size:36px;margin-bottom:10px}
    header p{font-size:18px;opacity:.95}
    .btn{display:inline-block;margin:10px;padding:12px 28px;border-radius:30px;text-decoration:none;font-weight:bold}
    .btn-primary{background:#fff;color:#0d6efd}
    .btn-outline{border:2px solid #fff;color:#fff}
    section{padding:60px 20px;max-width:1100px;margin:auto}
    h2{text-align:center;margin-bottom:40px;font-size:28px}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:25px}
    .card{background:#fff;border-radius:16px;padding:25px;box-shadow:0 10px 25px rgba(0,0,0,.05)}
    .card h3{margin-bottom:10px;color:#0d6efd}
    .cta{background:#0d6efd;color:#fff;text-align:center;padding:60px 20px}
    footer{background:#111;color:#aaa;text-align:center;padding:20px;font-size:14px}
    .user-menu{position:fixed;top:10px;left:10px;z-index:1000}
    .user-icon{cursor:pointer;font-size:24px;background:#fff;border-radius:50%;padding:10px;box-shadow:0 2px 5px rgba(0,0,0,.1)}
    .dropdown{display:none;position:absolute;top:50px;left:0;background:#fff;border-radius:8px;box-shadow:0 5px 15px rgba(0,0,0,.1);min-width:150px}
    .user-menu:hover .dropdown{display:block}
    .dropdown a{display:block;padding:10px;text-decoration:none;color:#222;border-bottom:1px solid #eee}
    .dropdown a:last-child{border-bottom:none}
    .dropdown form{margin:0}
    .dropdown button{background:none;border:none;padding:10px;width:100%;text-align:left;color:#222;cursor:pointer}
  </style>
</head>
<body>
@auth
<div class="user-menu">
  <div class="user-icon">👤</div>
  <div class="dropdown">
    <div class="user-info">
      <p>اسم المحل: {{ auth()->user()->shop->name ?? 'غير محدد' }}</p>
      <p>صاحب المحل: {{ auth()->user()->name }}</p>
    </div>
    <a href="{{ route('dashboard') }}">لوحة التحكم</a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit">تسجيل الخروج</button>
    </form>
  </div>
</div>
@endauth

<header>
  <h1>نظام ذكي لإدارة مبيعات محلك</h1>
  <p>حل متكامل لإدارة المبيعات، المخزون، الفروع والمتجر الإلكتروني</p>
  <a href="{{ route('register') }}" class="btn btn-primary">ابدأ تجربتك المجانية</a>
  <a href="{{ route('login') }}" class="btn btn-outline">تسجيل الدخول</a>
  <a href="#" class="btn btn-outline">اطلب عرض توضيحي</a>
</header>

<section>
  <h2>مناسب لأي نشاط تجاري</h2>
  <div class="grid">
    <div class="card">مواد غذائية</div>
    <div class="card">عطارة</div>
    <div class="card">أعلاف</div>
    <div class="card">بقالة وسوبر ماركت</div>
  </div>
</section>

<section>
  <h2>أهم المميزات</h2>
  <div class="grid">
    <div class="card"><h3>📦 المخزون</h3><p>متابعة لحظية وتنبيهات نقص الكمية</p></div>
    <div class="card"><h3>🧾 الفواتير</h3><p>بيع وشراء ومرتجعات بسهولة</p></div>
    <div class="card"><h3>🏬 الفروع</h3><p>إدارة محل رئيسي وعدة فروع</p></div>
    <div class="card"><h3>🌐 متجر أونلاين</h3><p>بيع أونلاين مع بوابات دفع</p></div>
  </div>
</section>

<section>
  <h2>الأمان والصلاحيات</h2>
  <div class="grid">
    <div class="card">صلاحيات حسب الدور الوظيفي</div>
    <div class="card">عزل بيانات كل محل</div>
    <div class="card">سجل نشاط المستخدمين</div>
  </div>
</section>

<div class="cta">
  <h2>جاهز تطور إدارة محلك؟</h2>
  <p>أنشئ حسابك الآن وابدأ في دقائق</p>
  <a href="{{ route('register') }}" class="btn btn-primary">إنشاء حساب</a>
</div>

<footer>
  © جميع الحقوق محفوظة – نظام إدارة مبيعات المحلات
</footer>

</body>
</html>
