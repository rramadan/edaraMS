<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($required ?? false)
            <span class="text-danger">*</span>
        @endif
    </label>
    @if($type === 'select')
        <select 
            id="{{ $name }}" 
            name="{{ $name }}" 
            class="form-select @error($name) is-invalid @enderror"
            @if($required ?? false) required @endif
        >
            <option value="">{{ $placeholder ?? 'اختر...' }}</option>
            @if(is_array($options ?? null))
                @foreach($options as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @if(old($name) == $optValue) selected @endif>{{ $optLabel }}</option>
                @endforeach
            @endif
        </select>
    @elseif($type === 'textarea')
        <textarea 
            id="{{ $name }}" 
            name="{{ $name }}" 
            class="form-control @error($name) is-invalid @enderror"
            rows="{{ $rows ?? 3 }}"
            @if($required ?? false) required @endif
        >{{ old($name, $value ?? '') }}</textarea>
    @elseif($type === 'file')
        <input 
            type="file" 
            id="{{ $name }}" 
            name="{{ $name }}" 
            class="form-control @error($name) is-invalid @enderror"
            @if($required ?? false) required @endif
            accept="{{ $accept ?? '' }}"
        />
    @else
        <input 
            type="{{ $type ?? 'text' }}" 
            id="{{ $name }}" 
            name="{{ $name }}" 
            class="form-control @error($name) is-invalid @enderror"
            value="{{ old($name, $value ?? '') }}"
            @if($required ?? false) required @endif
            placeholder="{{ $placeholder ?? '' }}"
        />
    @endif
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
