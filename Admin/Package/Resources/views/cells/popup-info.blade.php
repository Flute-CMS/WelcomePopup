<div class="d-flex items-center gap-3">
    <div class="popup-icon-box" style="width: 44px; height: 44px; border-radius: 12px; background: var(--transp-1); border: 1px solid var(--transp-2); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
        @if ($popup->mode === 'steps')
            <x-icon path="ph.bold.steps-bold" style="color: var(--accent); font-size: 20px;" />
        @else
            <x-icon path="{{ $popup->info_icon ?? 'ph.bold.info-bold' }}" style="color: {{ $popup->info_color ?? 'var(--accent)' }}; font-size: 20px;" />
        @endif
    </div>
    <div class="d-flex flex-column" style="min-width: 0;">
        <span class="fw-600">{{ $popup->name }}</span>
        <span class="text-muted text-small">
            {{ $popup->mode === 'steps' ? __('welcome_popup.admin.mode_steps') : __('welcome_popup.admin.mode_info') }}
        </span>
    </div>
</div>
