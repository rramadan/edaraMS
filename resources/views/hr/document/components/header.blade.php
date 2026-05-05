<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">{{ $title ?? 'المستندات' }}</h2>
        @if($subtitle ?? false)
            <small class="text-muted">{{ $subtitle }}</small>
        @endif
    </div>
    @if($action ?? false)
        <div>
            {{ $action }}
        </div>
    @endif
</div>
