<?php

namespace Flute\Modules\WelcomePopup\Services;

use Flute\Modules\WelcomePopup\database\Entities\WelcomePopup;
use Flute\Modules\WelcomePopup\database\Entities\WelcomePopupStep;

interface WelcomePopupServiceInterface
{
    public function getActivePopup(): ?WelcomePopup;

    public function shouldShowPopup(): bool;

    public function markPopupAsSeen(int $popupId): void;

    public function hasSeenPopup(int $popupId): bool;

    public function getStepsForPopup(int $popupId, bool $ignoreActive = false): array;

    public function getAllPopups(): array;

    public function getPopup(int $id): ?WelcomePopup;

    public function createPopup(array $data): WelcomePopup;

    public function updatePopup(WelcomePopup $popup, array $data): WelcomePopup;

    public function deletePopup(int $id): bool;

    public function getStep(int $id): ?WelcomePopupStep;

    public function createStep(int $popupId, array $data): WelcomePopupStep;

    public function updateStep(WelcomePopupStep $step, array $data): WelcomePopupStep;

    public function deleteStep(int $id): bool;

    public function updatePopupsOrder(array $order): void;

    public function updateStepsOrder(array $order): void;
}
