<div class="text-center py-5">
    <div class="display-1 text-muted mb-3">
        <i class="fas fa-file-slash"></i>
    </div>
    <h3 class="text-muted">{{ $message ?? 'لا توجد مستندات' }}</h3>
    @if($action ?? false)
        <p class="text-secondary mb-3">{{ $description ?? '' }}</p>
        {{ $action }}
    @endif
</div>
