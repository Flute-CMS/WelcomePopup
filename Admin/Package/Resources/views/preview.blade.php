<div class="welcome-popup-preview">
    <div class="welcome-popup-preview-container">
        @if ($mode === 'steps')
            <div class="welcome-popup-preview-card">
                <div class="welcome-popup-preview-icon">
                    <x-icon path="ph.bold.hand-waving-bold" />
                </div>
                <div class="welcome-popup-preview-content">
                    <h4>{{ __('welcome_popup.admin.preview_step_title') }}</h4>
                    <p>{{ __('welcome_popup.admin.preview_step_desc') }}</p>
                </div>
                <div class="welcome-popup-preview-footer">
                    <div class="welcome-popup-preview-dots">
                        <span class="welcome-popup-preview-dot active"></span>
                        <span class="welcome-popup-preview-dot"></span>
                        <span class="welcome-popup-preview-dot"></span>
                    </div>
                    <x-button type="primary" size="small">{{ __('welcome_popup.admin.preview_continue') }}</x-button>
                </div>
            </div>
        @else
            <div class="welcome-popup-preview-card welcome-popup-preview-card--info">
                <div class="welcome-popup-preview-icon">
                    <x-icon path="ph.bold.info-bold" />
                </div>
                <div class="welcome-popup-preview-content">
                    <h4>{{ __('welcome_popup.admin.preview_info_title') }}</h4>
                    <p class="text-center">{{ __('welcome_popup.admin.preview_info_desc') }}</p>
                </div>
                <x-button type="primary" class="w-100">{{ __('welcome_popup.admin.preview_okay') }}</x-button>
            </div>
        @endif
    </div>
</div>
