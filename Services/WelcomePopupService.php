<?php

namespace Flute\Modules\WelcomePopup\Services;

use DateTimeImmutable;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopup;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopupStep;

class WelcomePopupService implements WelcomePopupServiceInterface
{
    protected const COOKIE_PREFIX = 'welcome_popup_seen_';

    protected const COOKIE_LIFETIME = 365 * 24 * 60 * 60;

    public function getActivePopup(): ?WelcomePopup
    {
        $popups = WelcomePopup::query()
            ->where('active', true)
            ->orderBy('sort_order', 'ASC')
            ->fetchAll();

        foreach ($popups as $popup) {
            if ($this->shouldShowPopupForUser($popup)) {
                return $popup;
            }
        }

        return null;
    }

    public function shouldShowPopup(): bool
    {
        return $this->getActivePopup() !== null;
    }

    public function markPopupAsSeen(int $popupId): void
    {
        cookie()->set(self::COOKIE_PREFIX . $popupId, '1', self::COOKIE_LIFETIME);

        if (user()->isLoggedIn()) {
            $userId = user()->getCurrentUser()?->id;
            if ($userId) {
                cache()->set('welcome_popup_seen_' . $popupId . '_' . $userId, true, self::COOKIE_LIFETIME);
            }
        }
    }

    public function hasSeenPopup(int $popupId): bool
    {
        if (cookie()->get(self::COOKIE_PREFIX . $popupId)) {
            return true;
        }

        if (user()->isLoggedIn()) {
            $userId = user()->getCurrentUser()?->id;
            if ($userId && cache()->get('welcome_popup_seen_' . $popupId . '_' . $userId)) {
                return true;
            }
        }

        return false;
    }

    public function getStepsForPopup(int $popupId, bool $ignoreActive = false): array
    {
        $query = WelcomePopupStep::query()
            ->where('popup_id', $popupId)
            ->orderBy('sort_order', 'ASC');

        if (!$ignoreActive) {
            $query->where('active', true);
        }

        return $query->fetchAll();
    }

    public function getAllPopups(): array
    {
        return WelcomePopup::query()
            ->orderBy('sort_order', 'ASC')
            ->fetchAll();
    }

    public function getPopup(int $id): ?WelcomePopup
    {
        return WelcomePopup::findByPK($id);
    }

    public function createPopup(array $data): WelcomePopup
    {
        $popup = new WelcomePopup();
        $this->fillPopup($popup, $data);

        $maxOrder = WelcomePopup::query()
            ->orderBy('sort_order', 'DESC')
            ->fetchOne();

        $popup->sort_order = $maxOrder ? $maxOrder->sort_order + 1 : 0;
        $popup->save();

        return $popup;
    }

    public function updatePopup(WelcomePopup $popup, array $data): WelcomePopup
    {
        $this->fillPopup($popup, $data);
        $popup->updatedAt = new DateTimeImmutable();
        $popup->save();

        return $popup;
    }

    public function deletePopup(int $id): bool
    {
        $popup = WelcomePopup::findByPK($id);
        if (!$popup) {
            return false;
        }

        // Delete all steps
        $steps = WelcomePopupStep::query()->where('popup_id', $id)->fetchAll();
        foreach ($steps as $step) {
            $step->delete();
        }

        $popup->delete();

        return true;
    }

    public function getStep(int $id): ?WelcomePopupStep
    {
        return WelcomePopupStep::findByPK($id);
    }

    public function createStep(int $popupId, array $data): WelcomePopupStep
    {
        $step = new WelcomePopupStep();
        $step->popup = WelcomePopup::findByPK($popupId);
        $this->fillStep($step, $data);

        $maxOrder = WelcomePopupStep::query()
            ->where('popup_id', $popupId)
            ->orderBy('sort_order', 'DESC')
            ->fetchOne();

        $step->sort_order = $maxOrder ? $maxOrder->sort_order + 1 : 0;
        $step->save();

        return $step;
    }

    public function updateStep(WelcomePopupStep $step, array $data): WelcomePopupStep
    {
        $this->fillStep($step, $data);
        $step->save();

        return $step;
    }

    public function deleteStep(int $id): bool
    {
        $step = WelcomePopupStep::findByPK($id);
        if (!$step) {
            return false;
        }

        $step->delete();

        return true;
    }

    public function updatePopupsOrder(array $order): void
    {
        foreach ($order as $position => $id) {
            $popup = WelcomePopup::findByPK((int) $id);
            if ($popup) {
                $popup->sort_order = $position;
                $popup->save();
            }
        }
    }

    public function updateStepsOrder(array $order): void
    {
        foreach ($order as $position => $id) {
            $step = WelcomePopupStep::findByPK((int) $id);
            if ($step) {
                $step->sort_order = $position;
                $step->save();
            }
        }
    }

    protected function shouldShowPopupForUser(WelcomePopup $popup): bool
    {
        $isGuest = !user()->isLoggedIn();

        if ($isGuest && !$popup->show_for_guests) {
            return false;
        }

        if (!$isGuest && !$popup->show_for_users) {
            return false;
        }

        if ($popup->show_once && $this->hasSeenPopup($popup->id)) {
            return false;
        }

        if ($popup->mode === 'steps') {
            $steps = $this->getStepsForPopup($popup->id);
            if (empty($steps)) {
                return false;
            }
        }

        return true;
    }

    protected function fillPopup(WelcomePopup $popup, array $data): void
    {
        $popup->name = $data['name'] ?? $popup->name ?? 'Untitled';
        $popup->mode = $data['mode'] ?? $popup->mode ?? 'steps';
        $popup->active = isset($data['active']) ? (bool) $data['active'] : ($popup->active ?? true);
        $popup->show_once = isset($data['show_once']) ? (bool) $data['show_once'] : ($popup->show_once ?? true);
        $popup->show_for_guests = isset($data['show_for_guests']) ? (bool) $data['show_for_guests'] : ($popup->show_for_guests ?? false);
        $popup->show_for_users = isset($data['show_for_users']) ? (bool) $data['show_for_users'] : ($popup->show_for_users ?? true);

        // Info mode
        $popup->info_title = $data['info_title'] ?? $popup->info_title;
        $popup->info_content = $data['info_content'] ?? $popup->info_content;
        $popup->info_icon = $data['info_icon'] ?? $popup->info_icon;
        $popup->info_color = $data['info_color'] ?? $popup->info_color;
        $popup->info_button_text = $data['info_button_text'] ?? $popup->info_button_text;

        // Steps mode
        $popup->button_next = $data['button_next'] ?? $popup->button_next;
        $popup->button_finish = $data['button_finish'] ?? $popup->button_finish;
    }

    protected function fillStep(WelcomePopupStep $step, array $data): void
    {
        $step->title = $data['title'] ?? $step->title ?? '';
        $step->description = $data['description'] ?? $step->description ?? '';
        $step->icon = $data['icon'] ?? $step->icon;
        $step->color = $data['color'] ?? $step->color;
        $step->active = isset($data['active']) ? (bool) $data['active'] : ($step->active ?? true);
    }
}
