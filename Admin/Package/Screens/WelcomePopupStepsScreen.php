<?php

namespace Flute\Modules\WelcomePopup\Admin\Package\Screens;

use Flute\Admin\Platform\Actions\Button;
use Flute\Admin\Platform\Actions\DropDown;
use Flute\Admin\Platform\Actions\DropDownItem;
use Flute\Admin\Platform\Fields\Sight;
use Flute\Admin\Platform\Layouts\LayoutFactory;
use Flute\Admin\Platform\Repository;
use Flute\Admin\Platform\Screen;
use Flute\Admin\Platform\Support\Color;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopup;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopupStep;
use Flute\Modules\WelcomePopup\Services\WelcomePopupServiceInterface;

class WelcomePopupStepsScreen extends Screen
{
    public ?string $name = null;

    public ?string $description = null;

    public ?string $permission = 'admin.welcome_popup';

    public ?WelcomePopup $popup = null;

    public array $steps = [];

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

        $this->name = __('welcome_popup.admin.steps_title') . ': ' . $this->popup->name;
        $this->description = __('welcome_popup.admin.steps_description');

        $this->steps = $this->popupService->getStepsForPopup($this->popup->id, true);

        breadcrumb()
            ->add(__('def.admin_panel'), url('/admin'))
            ->add(__('welcome_popup.admin.menu'), url('/admin/welcome-popup'))
            ->add($this->popup->name, url('/admin/welcome-popup/edit/' . $this->popup->id))
            ->add(__('welcome_popup.admin.steps_title'));
    }

    public function commandBar(): array
    {
        return [
            Button::make(__('def.back'))
                ->redirect('/admin/welcome-popup/edit/' . $this->popup->id)
                ->type(Color::OUTLINE_SECONDARY)
                ->icon('ph.bold.arrow-left-bold'),

            Button::make(__('welcome_popup.admin.add_step'))
                ->redirect('/admin/welcome-popup/' . $this->popup->id . '/steps/edit')
                ->type(Color::PRIMARY)
                ->icon('ph.bold.plus-bold'),
        ];
    }

    public function layout(): array
    {
        return [
            LayoutFactory::sortable('steps', [
                Sight::make('step', __('welcome_popup.admin.step'))
                    ->render(static fn (WelcomePopupStep $step) => view('admin-welcome-popup::cells.step-info', compact('step'))),

                Sight::make('active', __('welcome_popup.admin.status'))
                    ->render(static fn (WelcomePopupStep $step) => view('admin-welcome-popup::cells.step-status', compact('step'))),

                Sight::make('actions', '')
                    ->render(fn (WelcomePopupStep $step) => DropDown::make()
                        ->icon('ph.regular.dots-three-outline-vertical')
                        ->list([
                            DropDownItem::make(__('def.edit'))
                                ->icon('ph.bold.pencil-bold')
                                ->redirect(url('/admin/welcome-popup/' . $this->popup->id . '/steps/edit/' . $step->id))
                                ->type(Color::OUTLINE_PRIMARY)
                                ->fullWidth(),

                            DropDownItem::make($step->active ? __('welcome_popup.admin.disable') : __('welcome_popup.admin.enable'))
                                ->method('toggleActive', ['id' => $step->id])
                                ->icon($step->active ? 'ph.bold.power-bold' : 'ph.bold.play-bold')
                                ->type($step->active ? Color::OUTLINE_WARNING : Color::OUTLINE_SUCCESS)
                                ->fullWidth(),

                            DropDownItem::make(__('def.delete'))
                                ->icon('ph.bold.trash-bold')
                                ->method('delete', ['id' => $step->id])
                                ->confirm(__('welcome_popup.admin.delete_step_confirm'))
                                ->type(Color::OUTLINE_DANGER)
                                ->fullWidth(),
                        ])),
            ])
                ->onSortEnd('updateOrder'),
        ];
    }

    public function updateOrder(): void
    {
        $sortableResult = json_decode(request()->input('sortableResult', '[]'), true);

        if (empty($sortableResult) || !is_array($sortableResult)) {
            return;
        }

        $order = [];
        foreach ($sortableResult as $index => $item) {
            $order[$index] = is_array($item) && isset($item['id']) ? (int) $item['id'] : (int) $item;
        }

        $this->popupService->updateStepsOrder($order);

        $this->flashMessage(__('welcome_popup.admin.order_updated'), 'success');
    }

    public function toggleActive(): void
    {
        $id = (int) request()->input('id');
        $step = $this->popupService->getStep($id);

        if (!$step) {
            $this->flashMessage(__('welcome_popup.admin.step_not_found'), 'error');

            return;
        }

        $newState = !$step->active;
        $this->popupService->updateStep($step, ['active' => $newState]);

        $message = $newState
            ? __('welcome_popup.admin.step_enabled')
            : __('welcome_popup.admin.step_disabled');

        $this->flashMessage($message, 'success');
    }

    public function delete(): void
    {
        $id = (int) request()->input('id');

        if ($this->popupService->deleteStep($id)) {
            $this->flashMessage(__('welcome_popup.admin.step_deleted'), 'success');
        } else {
            $this->flashMessage(__('welcome_popup.admin.step_not_found'), 'error');
        }
    }
}
