<?php

namespace Flute\Modules\WelcomePopup\Admin\Package\Screens;

use Flute\Admin\Platform\Actions\Button;
use Flute\Admin\Platform\Fields\Input;
use Flute\Admin\Platform\Fields\RichText;
use Flute\Admin\Platform\Fields\Select;
use Flute\Admin\Platform\Fields\Toggle;
use Flute\Admin\Platform\Layouts\LayoutFactory;
use Flute\Admin\Platform\Screen;
use Flute\Admin\Platform\Support\Color;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopup;
use Flute\Modules\WelcomePopup\Services\WelcomePopupServiceInterface;

class EditPopupScreen extends Screen
{
    public ?string $name = null;

    public ?string $description = null;

    public ?string $permission = 'admin.welcome_popup';

    public ?WelcomePopup $popup = null;

    public $mode = null;

    protected WelcomePopupServiceInterface $popupService;

    public function mount(): void
    {
        $this->popupService = app(WelcomePopupServiceInterface::class);

        $id = request()->attributes->get('id');

        if ($id) {
            $this->popup = $this->popupService->getPopup((int) $id);

            if (!$this->popup) {
                $this->flashMessage(__('welcome_popup.admin.popup_not_found'), 'error');
                $this->redirect('/admin/welcome-popup');

                return;
            }

            $this->name = __('welcome_popup.admin.edit_popup');
            $this->mode = request()->input('mode', $this->popup->mode);
        } else {
            $this->name = __('welcome_popup.admin.add_popup');
            $this->mode = request()->input('mode', 'steps');
        }

        breadcrumb()
            ->add(__('def.admin_panel'), url('/admin'))
            ->add(__('welcome_popup.admin.menu'), url('/admin/welcome-popup'))
            ->add($this->name);
    }

    public function commandBar(): array
    {
        $buttons = [
            Button::make(__('def.cancel'))
                ->redirect('/admin/welcome-popup')
                ->type(Color::OUTLINE_SECONDARY),
        ];

        if ($this->popup && $this->mode === 'steps') {
            $buttons[] = Button::make(__('welcome_popup.admin.manage_steps'))
                ->redirect('/admin/welcome-popup/' . $this->popup->id . '/steps')
                ->type(Color::OUTLINE_SECONDARY)
                ->icon('ph.bold.list-numbers-bold');
        }

        $buttons[] = Button::make(__('def.save'))
            ->method('save')
            ->type(Color::PRIMARY)
            ->icon('ph.bold.floppy-disk-bold');

        return $buttons;
    }

    public function layout(): array
    {
        return [
            LayoutFactory::columns([
                LayoutFactory::blank([
                    LayoutFactory::block([
                        LayoutFactory::field(
                            Input::make('name')
                                ->value(request()->input('name', $this->popup?->name ?? ''))
                                ->placeholder(__('welcome_popup.admin.popup_name_placeholder'))
                                ->required()
                        )->label(__('welcome_popup.admin.popup_name'))
                            ->required(),

                        LayoutFactory::split([
                            LayoutFactory::field(
                                Select::make('mode')
                                    ->options([
                                        'steps' => __('welcome_popup.admin.mode_steps'),
                                        'info' => __('welcome_popup.admin.mode_info'),
                                    ])
                                    ->value($this->mode)
                                    ->yoyo()
                            )->label(__('welcome_popup.admin.mode'))
                                ->popover(__('welcome_popup.admin.mode_help')),

                            LayoutFactory::field(
                                Toggle::make('active')
                                    ->checked(filter_var(request()->input('active', $this->popup?->active ?? true), FILTER_VALIDATE_BOOLEAN))
                            )->label(__('welcome_popup.admin.active')),
                        ])->ratio('50/50'),
                    ])->title(__('welcome_popup.admin.section_general')),

                    LayoutFactory::block([
                        LayoutFactory::split([
                            LayoutFactory::field(
                                Toggle::make('show_once')
                                    ->checked(filter_var(request()->input('show_once', $this->popup?->show_once ?? true), FILTER_VALIDATE_BOOLEAN))
                            )->label(__('welcome_popup.admin.show_once'))
                                ->popover(__('welcome_popup.admin.show_once_help')),

                            LayoutFactory::field(
                                Toggle::make('show_for_guests')
                                    ->checked(filter_var(request()->input('show_for_guests', $this->popup?->show_for_guests ?? false), FILTER_VALIDATE_BOOLEAN))
                            )->label(__('welcome_popup.admin.show_for_guests'))
                                ->popover(__('welcome_popup.admin.show_for_guests_help')),
                        ])->ratio('50/50'),

                        LayoutFactory::field(
                            Toggle::make('show_for_users')
                                ->checked(filter_var(request()->input('show_for_users', $this->popup?->show_for_users ?? true), FILTER_VALIDATE_BOOLEAN))
                        )->label(__('welcome_popup.admin.show_for_users'))
                            ->popover(__('welcome_popup.admin.show_for_users_help')),
                    ])->title(__('welcome_popup.admin.section_visibility')),

                    $this->mode === 'steps' ? $this->getStepsSettings() : $this->getInfoSettings(),
                ]),

                LayoutFactory::blank([
                    LayoutFactory::block([
                        LayoutFactory::view('admin-welcome-popup::preview', [
                            'mode' => $this->mode,
                        ]),
                    ])->title(__('welcome_popup.admin.preview')),
                ]),
            ]),
        ];
    }

    public function save(): void
    {
        $data = request()->input();

        $rules = [
            'name' => 'required|string|max-str-len:255',
        ];

        if (!$this->validate($rules, $data)) {
            return;
        }

        $popupData = [
            'name' => $data['name'],
            'mode' => $data['mode'] ?? 'steps',
            'active' => filter_var($data['active'], FILTER_VALIDATE_BOOLEAN),
            'show_once' => filter_var($data['show_once'], FILTER_VALIDATE_BOOLEAN),
            'show_for_guests' => filter_var($data['show_for_guests'], FILTER_VALIDATE_BOOLEAN),
            'show_for_users' => filter_var($data['show_for_users'], FILTER_VALIDATE_BOOLEAN),
            'button_next' => $data['button_next'] ?? null,
            'button_finish' => $data['button_finish'] ?? null,
            'info_title' => $data['info_title'] ?? null,
            'info_content' => $data['info_content'] ?? null,
            'info_icon' => $data['info_icon'] ?? null,
            'info_color' => $data['info_color'] ?? null,
            'info_button_text' => $data['info_button_text'] ?? null,
        ];

        if ($this->popup) {
            $this->popupService->updatePopup($this->popup, $popupData);
            $this->flashMessage(__('welcome_popup.admin.popup_updated'), 'success');
        } else {
            $popup = $this->popupService->createPopup($popupData);
            $this->flashMessage(__('welcome_popup.admin.popup_created'), 'success');

            if ($popupData['mode'] === 'steps') {
                $this->redirectTo('/admin/welcome-popup/' . $popup->id . '/steps', 300);

                return;
            }
        }

        $this->redirectTo('/admin/welcome-popup', 300);
    }

    protected function getStepsSettings()
    {
        return LayoutFactory::block([
            LayoutFactory::split([
                LayoutFactory::field(
                    Input::make('button_next')
                        ->value(request()->input('button_next', $this->popup?->button_next ?? __('welcome_popup.default.button_next')))
                        ->placeholder(__('welcome_popup.admin.button_next_placeholder'))
                )->label(__('welcome_popup.admin.button_next')),

                LayoutFactory::field(
                    Input::make('button_finish')
                        ->value(request()->input('button_finish', $this->popup?->button_finish ?? __('welcome_popup.default.button_finish')))
                        ->placeholder(__('welcome_popup.admin.button_finish_placeholder'))
                )->label(__('welcome_popup.admin.button_finish')),
            ])->ratio('50/50'),
        ])->title(__('welcome_popup.admin.section_steps'));
    }

    protected function getInfoSettings()
    {
        return LayoutFactory::block([
            LayoutFactory::split([
                LayoutFactory::field(
                    Input::make('info_title')
                        ->value(request()->input('info_title', $this->popup?->info_title ?? __('welcome_popup.default.info_title')))
                        ->placeholder(__('welcome_popup.admin.info_title_placeholder'))
                )->label(__('welcome_popup.admin.info_title'))
                    ->required(),

                LayoutFactory::field(
                    Input::make('info_button_text')
                        ->value(request()->input('info_button_text', $this->popup?->info_button_text ?? __('welcome_popup.default.info_button')))
                        ->placeholder(__('welcome_popup.admin.info_button_placeholder'))
                )->label(__('welcome_popup.admin.info_button')),
            ])->ratio('50/50'),

            LayoutFactory::split([
                LayoutFactory::field(
                    Input::make('info_icon')
                        ->type('icon')
                        ->value(request()->input('info_icon', $this->popup?->info_icon ?? 'ph.bold.info-bold'))
                )->label(__('welcome_popup.admin.info_icon')),

                LayoutFactory::field(
                    Input::make('info_color')
                        ->type('color')
                        ->value(request()->input('info_color', $this->popup?->info_color ?? '#3b82f6'))
                )->label(__('welcome_popup.admin.info_color')),
            ])->ratio('50/50'),

            LayoutFactory::field(
                RichText::make('info_content')
                    ->value(request()->input('info_content', $this->popup?->info_content ?? ''))
                    ->height(300)
                    ->enableImageUpload(true)
                    ->imageUploadEndpoint(url('/admin/api/upload-image'))
            )->label(__('welcome_popup.admin.info_content')),
        ])->title(__('welcome_popup.admin.section_info'));
    }
}
