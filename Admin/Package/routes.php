<?php

use Flute\Core\Router\Router;
use Flute\Modules\WelcomePopup\Admin\Package\Screens\EditPopupScreen;
use Flute\Modules\WelcomePopup\Admin\Package\Screens\EditStepScreen;
use Flute\Modules\WelcomePopup\Admin\Package\Screens\WelcomePopupListScreen;
use Flute\Modules\WelcomePopup\Admin\Package\Screens\WelcomePopupStepsScreen;

Router::screen('/admin/welcome-popup', WelcomePopupListScreen::class);
Router::screen('/admin/welcome-popup/edit', EditPopupScreen::class);
Router::screen('/admin/welcome-popup/edit/{id}', EditPopupScreen::class);
Router::screen('/admin/welcome-popup/{popup_id}/steps', WelcomePopupStepsScreen::class);
Router::screen('/admin/welcome-popup/{popup_id}/steps/edit', EditStepScreen::class);
Router::screen('/admin/welcome-popup/{popup_id}/steps/edit/{id}', EditStepScreen::class);
