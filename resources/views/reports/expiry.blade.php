@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير المنتجات قرب انتهاء الصلاحية</h1>

    <form method="GET" action="{{ route('reports.expiry') }}" class="row g-3 mb-4">
        <div class="col-md-2">
            <label class="form-label">عدد الأيام</label>
            <select class="form-select" name="days">
                @foreach([30,60,90,120] as $option)
                    <option value="{{ $option }}" {{ $days == $option ? 'selected' : '' }}>{{ $option }} يوم</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">الفرع</label>
            <select class="form-select" name="branch_id">
                <option value="">جميع الفروع</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">التصنيف</label>
            <select class="form-select" name="category_id">
                <option value="">كل التصنيفات</option>
                @foreach(App\Models\Category::whereIn('id', $categories)->get() as $category)
                    <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">المنتج</label>
            <select class="form-select" name="inventory_id">
                <option value="">كل المنتجات</option>
                @foreach($inventories as $item)
                    <option value="{{ $item->id }}" {{ $inventoryId == $item->id ? 'selected' : '' }}>{{ $item->product_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">عرض</button>
            <a href="{{ route('reports.expiry.export-excel', request()->query()) }}" class="btn btn-success">تصدير Excel</a>
            <!--<a href="{{ route('reports.expiry.export-pdf', request()->query()) }}" class="btn btn-danger">تصدير PDF</a>-->
            <a href="{{ route('reports.expiry.notify', request()->query()) }}" class="btn btn-warning">إرسال تنبيه</a>
        </div>
    </form>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">الإشعارات التلقائية</h5>
            <p class="card-text">يمكنك إرسال إشعارات انتهاء الصلاحية تلقائياً باستخدام الفلاتر الحالية.</p>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="autoNotifyOnLoad">
                <label class="form-check-label" for="autoNotifyOnLoad">إرسال تلقائي عند تحميل الصفحة</label>
            </div>
            <button type="button" id="sendAutoNotifications" class="btn btn-warning">إرسال الآن</button>
            <div id="autoNotifyAlert" class="mt-3"></div>
        </div>
    </div>

    @if($reportRows->isEmpty())
        <div class="alert alert-info">لا توجد دفعات ضمن الفترة المحددة.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الكمية</th>
                        <th>تاريخ الصلاحية</th>
                        <th>الأيام المتبقية</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportRows as $row)
                        @php
                            $color = 'bg-success text-white';
                            $statusText = 'جيد';
                            $productName = $row['inventory']->product_name ?? 'غير محدد';

                            if ($row['status'] == 'expired') {
                                $color = 'bg-danger text-white';
                                $statusText = 'منتهي';
                            } elseif ($row['status'] == 'near_expiry') {
                                $color = 'bg-warning text-dark';
                                $statusText = 'قريب الانتهاء';
                            }
                        @endphp
                        <tr>
                            <td>{{ $productName }}</td>
                            <td>{{ $row['total_quantity'] }}</td>
                            <td>{{ $row['nearest_expiry']->format('Y-m-d') }}</td>
                            <td>{{ $row['days_remaining'] }}</td>
                            <td class="{{ $color }}">{{ $statusText }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@push('scripts')
<script>
    $(function () {
        const sendUrl = "{{ route('reports.expiry.notify-auto', request()->query()) }}";
        const alertContainer = $('#autoNotifyAlert');

        function showAlert(type, message) {
            alertContainer.html(`<div class="alert alert-${type} alert-dismissible fade show" role="alert">${message}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
        }

        function sendExpiryNotificationsAuto() {
            showAlert('info', 'جاري إرسال الإشعارات...');

            $.get(sendUrl)
                .done(function (response) {
                    if (response.status === 'success') {
                        showAlert('success', response.message);
                    } else {
                        showAlert('info', response.message);
                    }
                })
                .fail(function () {
                    showAlert('danger', 'حدث خطأ أثناء إرسال الإشعارات. حاول مرة أخرى.');
                });
        }

        $('#sendAutoNotifications').on('click', function () {
            sendExpiryNotificationsAuto();
        });

        const autoNotifySaved = localStorage.getItem('expiryAutoNotify');
        if (autoNotifySaved === '1') {
            $('#autoNotifyOnLoad').prop('checked', true);
            sendExpiryNotificationsAuto();
        }

        $('#autoNotifyOnLoad').on('change', function () {
            localStorage.setItem('expiryAutoNotify', $(this).is(':checked') ? '1' : '0');
        });
    });
</script>
@endpush
@endsection
