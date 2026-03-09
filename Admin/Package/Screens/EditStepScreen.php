<?php

namespace Flute\Modules\WelcomePopup\Admin\Package\Screens;

use Flute\Admin\Platform\Actions\Button;
use Flute\Admin\Platform\Fields\Input;
use Flute\Admin\Platform\Fields\TextArea;
use Flute\Admin\Platform\Fields\Toggle;
use Flute\Admin\Platform\Layouts\LayoutFactory;
use Flute\Admin\Platform\Screen;
use Flute\Admin\Platform\Support\Color;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopup;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopupStep;
use Flute\Modules\WelcomePopup\Services\WelcomePopupServiceInterface;

class EditStepScreen extends Screen
{
    public ?string $name = null;

    public ?string $description = null;

    public ?string $permission = 'admin.welcome_popup';

    public ?WelcomePopup $popup = null;

    public ?WelcomePopupStep $step = null;

    protected WelcomePopupServiceInterface $popupService;

    public function mount(): void
    {
        $this->popupService = app(WelcomePopupServiceInterface::class);

        $popupId = (int) request()->attributes->get('popup_id');
        $this->popup = $this->popupService->getPopup($popupId);

        if (!$this->popup) {
            $this->flashMessage(__('welcome_popup.admin.popup_not_found'), 'error');
            $this->redirect('/admin/welcome-popup');

            return;
        }

        if ($this->popup->mode !== 'steps') {
            $this->flashMessage(__('welcome_popup.admin.not_steps_mode'), 'warning');
            $this->redirect('/admin/welcome-popup/edit/' . $this->popup->id);

            return;
        }

        $stepId = request()->attributes->get('id');
        if ($stepId) {
            $this->step = $this->popupService->getStep((int) $stepId);

            if (!$this->step) {
                $this->flashMessage(__('welcome_popup.admin.step_not_found'), 'error');
                $this->redirect('/admin/welcome-popup/' . $this->popup->id . '/steps');

                return;
            }

            $this->name = __('welcome_popup.admin.edit_step');
        } else {
            $this->name = __('welcome_popup.admin.add_step');
        }

        breadcrumb()
            ->add(__('def.admin_panel'), url('/admin'))
            ->add(__('welcome_popup.admin.menu'), url('/admin/welcome-popup'))
            ->add($this->popup->name, url('/admin/welcome-popup/edit/' . $this->popup->id))
            ->add(__('welcome_popup.admin.steps_title'), url('/admin/welcome-popup/' . $this->popup->id . '/steps'))
            ->add($this->name);
    }

    public function commandBar(): array
    {
        return [
            Button::make(__('def.cancel'))
                ->redirect('/admin/welcome-popup/' . $this->popup->id . '/steps')
                ->type(Color::OUTLINE_SECONDARY),

            Button::make(__('def.save'))
                ->method('save')
                ->type(Color::PRIMARY)
                ->icon('ph.bold.floppy-disk-bold'),
        ];
    }

    public function layout(): array
    {
        return [
            LayoutFactory::columns([
                LayoutFactory::block([
                    LayoutFactory::field(
                        Input::make('title')
                            ->value(request()->input('title', $this->step?->title ?? ''))
                            ->placeholder(__('welcome_popup.admin.step_title_placeholder'))
                            ->required()
                    )->label(__('welcome_popup.admin.step_title'))
                        ->required(),

                    LayoutFactory::field(
                        TextArea::make('description')
                            ->value(request()->input('description', $this->step?->description ?? ''))
                            ->placeholder(__('welcome_popup.admin.step_description_placeholder'))
                            ->rows(4)
                            ->required()
                    )->label(__('welcome_popup.admin.step_description'))
                        ->required(),
                ])->title(__('welcome_popup.admin.section_content')),

                LayoutFactory::block([
                    LayoutFactory::field(
                        Input::make('icon')
                            ->type('icon')
                            ->value(request()->input('icon', $this->step?->icon ?? ''))
                    )->label(__('welcome_popup.admin.step_icon'))
                        ->popover(__('welcome_popup.admin.step_icon_help')),

                    LayoutFactory::field(
                        Input::make('color')
                            ->type('color')
                            ->value(request()->input('color', $this->step?->color ?? '#6366f1'))
                    )->label(__('welcome_popup.admin.step_color')),

                    LayoutFactory::field(
                        Toggle::make('active')
                            ->checked(filter_var(request()->input('active', $this->step?->active ?? true), FILTER_VALIDATE_BOOLEAN))
                    )->label(__('welcome_popup.admin.step_active')),
                ])->title(__('welcome_popup.admin.section_appearance')),
            ]),
        ];
    }

    public function save(): void
    {
        $data = request()->input();

        $rules = [
            'title' => 'required|string|max-str-len:255',
            'description' => 'required|string|max-str-len:1000',
        ];

        if (!$this->validate($rules, $data)) {
            return;
        }

        $stepData = [
            'title' => $data['title'],
            'description' => $data['description'],
            'icon' => $data['icon'] ?? null,
            'color' => $data['color'] ?? null,
            'active' => filter_var($data['active'], FILTER_VALIDATE_BOOLEAN),
        ];

        if ($this->step) {
            $this->popupService->updateStep($this->step, $stepData);
            $this->flashMessage(__('welcome_popup.admin.step_updated'), 'success');
        } else {
            $this->popupService->createStep($this->popup->id, $stepData);
            $this->flashMessage(__('welcome_popup.admin.step_created'), 'success');
        }

        $this->redirectTo('/admin/welcome-popup/' . $this->popup->id . '/steps', 300);
    }
}
