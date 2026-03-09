@php
    $color = $step->color ?? '#6366f1';
    $icon = $step->icon ?: 'ph.bold.sparkle-bold';
@endphp

<div class="d-flex items-center gap-3">
    <div style="width: 44px; height: 44px; border-radius: 12px; background: {{ $color }}15; border: 1px solid {{ $color }}30; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
        <x-icon path="{{ $icon }}" style="color: {{ $color }}; font-size: 20px;" />
    </div>
    <div class="d-flex flex-column" style="min-width: 0;">
        <span class="fw-600">{{ $step->title }}</span>
        <span class="text-muted text-small" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;">
            {{ $step->description }}
        </span>
    </div>
</div>
