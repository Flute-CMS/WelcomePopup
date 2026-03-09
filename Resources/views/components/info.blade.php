@php
    $color = $info['color'] ?? '#3b82f6';
@endphp

<div class="welcome-popup__info" data-color="{{ $color }}">
    {{-- Background glow --}}
    <div class="welcome-popup__glow welcome-popup__glow--center" style="background: {{ $color }}20;"></div>

    {{-- Content --}}
    <div class="welcome-popup__content welcome-popup__content--info">
        {{-- Close button --}}
        <button type="button" class="welcome-popup__close welcome-popup__close--info" aria-label="{{ __('def.close') }}">
            <x-icon path="ph.bold.x-bold" />
        </button>

        {{-- Icon --}}
        <div class="welcome-popup__icon-wrapper welcome-popup__icon-wrapper--info" style="background: {{ $color }}15; border-color: {{ $color }}30;">
            <x-icon path="{{ $info['icon'] ?? 'ph.bold.info-bold' }}" style="color: {{ $color }}; font-size: 28px;" />
        </div>

        {{-- Text --}}
        <h3 class="welcome-popup__title welcome-popup__title--info">{{ $info['title'] ?? '' }}</h3>
        
        @if (!empty($info['content']))
            <div class="welcome-popup__body welcome-popup__body--info">
                <div class="welcome-popup__info-text md-content">
                    {!! markdown()->parse($info['content']) !!}
                </div>
            </div>
        @endif

        {{-- Action button --}}
        <x-button type="primary" class="w-100 welcome-popup__btn--action">
            {{ $info['button_text'] ?? __('welcome_popup.default.info_button') }}
        </x-button>
    </div>
</div>
