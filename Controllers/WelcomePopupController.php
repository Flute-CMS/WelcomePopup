<?php

namespace Flute\Modules\WelcomePopup\Controllers;

use Flute\Core\Router\Annotations\Route;
use Flute\Core\Support\BaseController;
use Flute\Modules\WelcomePopup\Services\WelcomePopupServiceInterface;

class WelcomePopupController extends BaseController
{
    protected WelcomePopupServiceInterface $welcomePopupService;

    public function __construct(WelcomePopupServiceInterface $welcomePopupService)
    {
        $this->welcomePopupService = $welcomePopupService;
    }

    #[Route('/api/welcome-popup/seen', name: 'welcome-popup.seen', methods: ['POST'])]
    public function markAsSeen()
    {
        $popupId = (int) request()->input('popup_id', 0);

        if ($popupId > 0) {
            $this->welcomePopupService->markPopupAsSeen($popupId);
        }

        return response()->json(['success' => true]);
    }
}
