@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">تسجيل تقييم أداء</h3>

    <form action="{{ route('hr.performances.store') }}" method="POST" class="row g-3">
        @csrf

        @if($errors->any())
            <div class="col-12">
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">الموظف</label>
                        <select id="employee_select" name="employee_id" class="form-control">
                            <option value="">-- اختر موظف --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                            @endforeach
                        </select>
                        @error('employee_id') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الشهر</label>
                            <select id="month_select" name="month" class="form-control">
                                <option value="">-- شهر --</option>
                                @for($m=1;$m<=12;$m++)
                                    <option value="{{ $m }}" {{ old('month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endfor
                            </select>
                            @error('month') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">السنة</label>
                            <select id="year_select" name="year" class="form-control">
                                <option value="">-- سنة --</option>
                                @php $current = now()->year; @endphp
                                @for($y = $current; $y >= 2020; $y--)
                                    <option value="{{ $y }}" {{ old('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                            @error('year') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">إجمالي المبيعات</label>
                            <input id="total_sales" name="total_sales" type="number" step="0.01" class="form-control" value="{{ old('total_sales', 0) }}" />
                            @error('total_sales') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">عدد الفواتير</label>
                            <input id="number_of_invoices" name="number_of_invoices" type="number" class="form-control" value="{{ old('number_of_invoices', 0) }}" />
                            @error('number_of_invoices') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">نسبة المرتجعات (%)</label>
                            <input id="returns_percentage" name="returns_percentage" type="number" step="0.01" class="form-control" value="{{ old('returns_percentage', 0) }}" max="100" />
                            @error('returns_percentage') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">تقييم المدير (0-5)</label>
                            <select id="manager_rating" name="manager_rating" class="form-control">
                                @for($r=0;$r<=5;$r++)
                                    <option value="{{ $r }}" {{ old('manager_rating', 3) == $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endfor
                            </select>
                            @error('manager_rating') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">نقاط الحضور (0-5)</label>
                        <input id="attendance_score" name="attendance_score" type="number" step="0.01" class="form-control" value="{{ old('attendance_score', 0) }}" max="5" />
                        @error('attendance_score') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="feedback" class="form-control" rows="3">{{ old('feedback') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">حفظ</button>
                        <a href="{{ route('hr.performances.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top" style="top:20px">
                <div class="card-body">
                    <h5 class="card-title">ملخص الموظف</h5>
                    <div id="employee_stats" class="mb-3">
                        <div class="mb-2"><strong>إجمالي المبيعات:</strong> <span id="total_sales_display">0</span></div>
                        <div class="mb-2"><strong>عدد الفواتير:</strong> <span id="number_of_invoices_display">0</span></div>
                        <div class="mb-2"><strong>نسبة المرتجعات (%):</strong> <span id="returns_percentage_display">0</span></div>
                        <hr />
                        <div class="mb-2"><strong>النقاط الإجمالية (تقديرية):</strong>
                            <div class="mt-1">
                                <input id="overall_score_display" type="text" class="form-control" value="0" readonly />
                            </div>
                        </div>
                        <small class="text-muted">تحسب النتيجة فور تغيير القيم.</small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const employeeSelect = document.getElementById('employee_select');
    const monthSelect = document.getElementById('month_select');
    const yearSelect = document.getElementById('year_select');

    function fillFields(data){
        if(!data) return;
        document.getElementById('total_sales').value = data.total_sales ?? 0;
        document.getElementById('number_of_invoices').value = data.number_of_invoices ?? 0;
        document.getElementById('returns_percentage').value = data.returns_percentage ?? 0;
        document.getElementById('manager_rating').value = data.manager_rating ?? 3;
        document.getElementById('attendance_score').value = data.attendance_score ?? 0;

        const t = document.getElementById('total_sales_display');
        const n = document.getElementById('number_of_invoices_display');
        const r = document.getElementById('returns_percentage_display');
        if(t) t.textContent = (data.total_sales ?? 0);
        if(n) n.textContent = (data.number_of_invoices ?? 0);
        if(r) r.textContent = (data.returns_percentage ?? 0);

        computeEstimate();
    }

    async function fetchStatsForEmployee(empId){
        if(!empId) return;
        const month = monthSelect ? monthSelect.value : '';
        const year = yearSelect ? yearSelect.value : '';
        const url = `{{ url('hr/performances/employee-stats') }}/${empId}` + (month || year ? `?month=${encodeURIComponent(month)}&year=${encodeURIComponent(year)}` : '');
        try{
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if(!res.ok) throw new Error('Network response was not ok');
            const json = await res.json();
            fillFields(json);
        }catch(err){
            console.error('Failed to fetch employee stats', err);
        }
    }

    function computeEstimate(){
        const sales = parseFloat(document.getElementById('total_sales').value) || 0;
        const invoices = parseFloat(document.getElementById('number_of_invoices').value) || 0;
        const returns = parseFloat(document.getElementById('returns_percentage').value) || 0;
        const attendance = parseFloat(document.getElementById('attendance_score').value) || 0;
        const manager = parseFloat(document.getElementById('manager_rating').value) || 0;

        const salesTarget = 100000;
        const invoiceTarget = 100;

        const salesNorm = salesTarget > 0 ? Math.min(sales / salesTarget, 1) : 0;
        const invoiceNorm = invoiceTarget > 0 ? Math.min(invoices / invoiceTarget, 1) : 0;
        const returnsNorm = 1 - Math.min(Math.max(returns, 0), 100) / 100;
        const attendanceNorm = Math.min(Math.max(attendance, 0), 5) / 5;
        const managerNorm = Math.min(Math.max(manager, 0), 5) / 5;

        const overall = ((salesNorm * 0.30) + (invoiceNorm * 0.20) + (returnsNorm * 0.30) + (attendanceNorm * 0.10) + (managerNorm * 0.10)) * 100;
        const out = document.getElementById('overall_score_display');
        if(out) out.value = Math.round(overall * 100) / 100;
    }

    ['total_sales','number_of_invoices','returns_percentage','attendance_score','manager_rating'].forEach(id => {
        const el = document.getElementById(id);
        if(el) el.addEventListener('input', computeEstimate);
    });

    if(employeeSelect){
        employeeSelect.addEventListener('change', function(){
            const empId = this.value;
            fillFields({ total_sales:0, number_of_invoices:0, returns_percentage:0, manager_rating:3, attendance_score:0 });
            fetchStatsForEmployee(empId);
        });

        if(employeeSelect.value){
            fillFields({ total_sales:0, number_of_invoices:0, returns_percentage:0, manager_rating:3, attendance_score:0 });
            fetchStatsForEmployee(employeeSelect.value);
        }
    }

    if(monthSelect) monthSelect.addEventListener('change', ()=>{ if(employeeSelect.value) fetchStatsForEmployee(employeeSelect.value); });
    if(yearSelect) yearSelect.addEventListener('change', ()=>{ if(employeeSelect.value) fetchStatsForEmployee(employeeSelect.value); });

    computeEstimate();
})();
</script>
@endpush
