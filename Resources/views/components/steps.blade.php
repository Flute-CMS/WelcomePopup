@php
    $stepsJson = collect($steps)->map(fn($step) => [
        'id' => $step->id,
        'title' => $step->title,
        'description' => $step->description,
        'icon' => $step->icon ?: 'ph.bold.sparkle-bold',
        'color' => $step->color ?? '#6366f1',
    ])->values()->toJson();
    
    $firstStep = $steps[0] ?? null;
    $firstColor = $firstStep?->color ?? '#6366f1';
    $firstIcon = $firstStep?->icon ?: 'ph.bold.sparkle-bold';
@endphp

<div class="welcome-popup__steps" data-steps='{{ $stepsJson }}'>
    {{-- Dynamic background glow --}}
    <div class="welcome-popup__glow welcome-popup__glow--top" style="background: linear-gradient(135deg, {{ $firstColor }}30, transparent);"></div>
    <div class="welcome-popup__glow welcome-popup__glow--bottom" style="background: linear-gradient(315deg, {{ $firstColor }}30, transparent);"></div>

    {{-- Content container --}}
    <div class="welcome-popup__content">
        {{-- Header --}}
        <div class="welcome-popup__header">
            <div class="welcome-popup__icon-wrapper welcome-popup__icon-wrapper-big">
                <x-icon path="{{ $firstIcon }}" style="color: {{ $firstColor }};" />
            </div>
            <button type="button" class="welcome-popup__close" aria-label="{{ __('def.close') }}">
                <x-icon path="ph.bold.x-bold" />
            </button>
        </div>

        {{-- Text content --}}
        <div class="welcome-popup__body">
            <h2 class="welcome-popup__title">{{ $firstStep?->title ?? '' }}</h2>
            <p class="welcome-popup__description">{{ $firstStep?->description ?? '' }}</p>
        </div>

        {{-- Footer navigation --}}
        <div class="welcome-popup__footer">
            <div class="welcome-popup__dots">
                @foreach ($steps as $index => $step)
                    <span class="welcome-popup__dot @if($index === 0) welcome-popup__dot--active @endif" data-index="{{ $index }}"></span>
                @endforeach
            </div>

            <x-button type="primary" class="welcome-popup__btn--action">
                <span class="welcome-popup__btn-text">{{ $config['button_next'] }}</span>
                <x-icon path="ph.bold.arrow-right-bold" />
            </x-button>
        </div>
    </div>
</div>
