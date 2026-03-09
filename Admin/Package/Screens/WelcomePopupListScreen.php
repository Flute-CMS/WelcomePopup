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
use Flute\Modules\WelcomePopup\Services\WelcomePopupServiceInterface;

class WelcomePopupListScreen extends Screen
{
    public ?string $name = null;

    public ?string $description = null;

    public ?string $permission = 'admin.welcome_popup';

    protected WelcomePopupServiceInterface $popupService;

    public function mount(): void
    {
        $this->popupService = app(WelcomePopupServiceInterface::class);

        $this->name = __('welcome_popup.admin.title');
        $this->description = __('welcome_popup.admin.description');

        breadcrumb()
            ->add(__('def.admin_panel'), url('/admin'))
            ->add(__('welcome_popup.admin.menu'));
    }

    public function commandBar(): array
    {
        return [
            Button::make(__('welcome_popup.admin.add_popup'))
                ->redirect('/admin/welcome-popup/edit')
                ->type(Color::PRIMARY)
                ->icon('ph.bold.plus-bold'),
        ];
    }

    public function layout(): array
    {
        return [
            LayoutFactory::sortable('popups', [
                Sight::make('popup', __('welcome_popup.admin.popup'))
                    ->render(static fn (WelcomePopup $popup) => view('admin-welcome-popup::cells.popup-info', compact('popup'))),

                Sight::make('active', __('welcome_popup.admin.status'))
                    ->render(static fn (WelcomePopup $popup) => view('admin-welcome-popup::cells.popup-status', compact('popup'))),

                Sight::make('visibility', __('welcome_popup.admin.visibility'))
                    ->render(static fn (WelcomePopup $popup) => view('admin-welcome-popup::cells.popup-visibility', compact('popup'))),

                Sight::make('actions', '')
                    ->render(static fn (WelcomePopup $popup) => DropDown::make()
                        ->icon('ph.regular.dots-three-outline-vertical')
                        ->list([
                            DropDownItem::make(__('def.edit'))
                                ->icon('ph.bold.pencil-bold')
                                ->redirect(url('/admin/welcome-popup/edit/' . $popup->id))
                                ->type(Color::OUTLINE_PRIMARY)
                                ->fullWidth(),

                            DropDownItem::make(__('welcome_popup.admin.manage_steps'))
                                ->icon('ph.bold.list-numbers-bold')
                                ->redirect(url('/admin/welcome-popup/' . $popup->id . '/steps'))
                                ->canSee($popup->mode === 'steps')
                                ->type(Color::OUTLINE_PRIMARY)
                                ->fullWidth(),

                            DropDownItem::make($popup->active ? __('welcome_popup.admin.disable') : __('welcome_popup.admin.enable'))
                                ->method('toggleActive', ['id' => $popup->id])
                                ->icon($popup->active ? 'ph.bold.power-bold' : 'ph.bold.play-bold')
                                ->type($popup->active ? Color::OUTLINE_WARNING : Color::OUTLINE_SUCCESS)
                                ->fullWidth(),

                            DropDownItem::make(__('def.delete'))
                                ->icon('ph.bold.trash-bold')
                                ->method('delete', ['id' => $popup->id])
                                ->confirm(__('welcome_popup.admin.delete_popup_confirm'))
                                ->type(Color::OUTLINE_DANGER)
                                ->fullWidth(),
                        ])),
            ])
                ->onSortEnd('updateOrder'),
        ];
    }

    public function query(): array
    {
        return [
            'popups' => $this->popupService->getAllPopups(),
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

        $this->popupService->updatePopupsOrder($order);

        $this->flashMessage(__('welcome_popup.admin.order_updated'), 'success');
    }

    public function toggleActive(): void
    {
        $id = (int) request()->input('id');
        $popup = $this->popupService->getPopup($id);

        if (!$popup) {
            $this->flashMessage(__('welcome_popup.admin.popup_not_found'), 'error');

            return;
        }

        $newState = !$popup->active;
        $this->popupService->updatePopup($popup, ['active' => $newState]);

        $message = $newState
            ? __('welcome_popup.admin.popup_enabled')
            : __('welcome_popup.admin.popup_disabled');

        $this->flashMessage($message, 'success');
    }

    public function delete(): void
    {
        $id = (int) request()->input('id');

        if ($this->popupService->deletePopup($id)) {
            $this->flashMessage(__('welcome_popup.admin.popup_deleted'), 'success');
        } else {
            $this->flashMessage(__('welcome_popup.admin.popup_not_found'), 'error');
        }
    }

    public function build(Repository $repository)
    {
        $data = $this->query();

        foreach ($data as $key => $value) {
            $repository->set($key, $value);
        }

        return parent::build($repository);
    }
}
