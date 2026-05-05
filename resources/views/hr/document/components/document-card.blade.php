<div class="card mb-3 shadow-sm border-0">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h5 class="card-title mb-2">{{ $document->file_name }}</h5>
                <div class="document-meta">
                    <p class="mb-1">
                        <strong>الموظف:</strong> 
                        <span class="badge bg-primary">{{ $document->employee?->name ?? 'غير محدد' }}</span>
                    </p>
                    <p class="mb-1">
                        <strong>النوع:</strong> 
                        <span class="badge bg-info">{{ $document->document_type }}</span>
                    </p>
                    @if($document->issue_date)
                        <p class="mb-1">
                            <strong>تاريخ الإصدار:</strong> 
                            {{ $document->issue_date->format('d/m/Y') }}
                        </p>
                    @endif
                    @if($document->expiry_date)
                        <p class="mb-0">
                            <strong>تاريخ الانتهاء:</strong> 
                            <span class="@if($document->expiry_date < now()) text-danger @elseif($document->expiry_date < now()->addDays(30)) text-warning @else text-success @endif">
                                {{ $document->expiry_date->format('d/m/Y') }}
                            </span>
                        </p>
                    @endif
                </div>
            </div>
            <div class="col-md-5 text-end">
                <div class="btn-group" role="group">
                    <a href="{{ route('hr.documents.show', $document) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i> عرض
                    </a>
                    @can('hr-manage')
                        <a href="{{ route('hr.documents.edit', $document) }}" class="btn btn-sm btn-outline-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <form method="POST" action="{{ route('hr.documents.destroy', $document) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد؟')">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
