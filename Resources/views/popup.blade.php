@php
    $mode = $popup->mode;
    $config = [
        'popupId' => $popup->id,
        'mode' => $mode,
        'show_once' => $popup->show_once,
        'button_next' => $popup->button_next ?? __('welcome_popup.default.button_next'),
        'button_finish' => $popup->button_finish ?? __('welcome_popup.default.button_finish'),
    ];
    $steps = $mode === 'steps' ? $service->getStepsForPopup($popup->id) : [];
    $info = $popup->getInfoSettings();
@endphp

<div id="welcome-popup" class="welcome-popup" data-config='@json($config)'>
    <div class="welcome-popup__backdrop"></div>
    
    <div class="welcome-popup__card">
        @if ($mode === 'steps')
            @include('welcome-popup::components.steps', ['steps' => $steps, 'config' => $config])
        @else
            @include('welcome-popup::components.info', ['info' => $info])
        @endif
    </div>
</div>

@at('Modules/WelcomePopup/Resources/assets/js/welcome-popup.js')
