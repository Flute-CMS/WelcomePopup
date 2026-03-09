<?php

namespace Flute\Modules\WelcomePopup\Admin\Package;

use Flute\Admin\Support\AbstractAdminPackage;

class WelcomePopupAdminPackage extends AbstractAdminPackage
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadRoutesFromFile('routes.php');
        $this->loadViews('Resources/views', 'admin-welcome-popup');
        $this->loadTranslations('Resources/lang');
        $this->registerScss('Resources/assets/scss/welcome-popup-admin.scss');
    }

    public function getPermissions(): array
    {
        return ['admin', 'admin.welcome_popup'];
    }

    public function getMenuItems(): array
    {
        return [
            [
                'title' => __('welcome_popup.admin.menu'),
                'icon' => 'ph.bold.hand-waving-bold',
                'url' => url('/admin/welcome-popup'),
                'permission' => 'admin.welcome_popup',
            ],
        ];
    }

    public function getPriority(): int
    {
        return 105;
    }
}
