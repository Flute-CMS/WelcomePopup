<div class="d-flex gap-2">
    @if ($popup->show_for_guests)
        <span class="badge ghost-primary" data-tooltip="{{ __('welcome_popup.admin.show_for_guests_help') }}">
            <x-icon path="ph.bold.user-bold" style="font-size: 12px; margin-right: 3px" />
            {{ __('welcome_popup.admin.guests') }}
        </span>
    @endif
    @if ($popup->show_for_users)
        <span class="badge ghost-primary" data-tooltip="{{ __('welcome_popup.admin.show_for_users_help') }}">
            <x-icon path="ph.bold.users-bold" style="font-size: 12px; margin-right: 3px" />
            {{ __('welcome_popup.admin.users') }}
        </span>
    @endif
    @if ($popup->show_once)
        <span class="badge ghost-primary" data-tooltip="{{ __('welcome_popup.admin.show_once_help') }}">
            <x-icon path="ph.bold.eye-bold" style="font-size: 12px; margin-right: 3px" />
            {{ __('welcome_popup.admin.once') }}
        </span>
    @endif
</div>
