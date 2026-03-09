<?php

namespace Flute\Modules\WelcomePopup\Providers;

use Flute\Core\Support\ModuleServiceProvider;
use Flute\Modules\WelcomePopup\Admin\Package\WelcomePopupAdminPackage;
use Flute\Modules\WelcomePopup\Services\WelcomePopupService;
use Flute\Modules\WelcomePopup\Services\WelcomePopupServiceInterface;

class WelcomePopupProvider extends ModuleServiceProvider
{
    public array $extensions = [];

    public function boot(\DI\Container $container): void
    {
        $this->bootstrapModule();

        $container->set(WelcomePopupServiceInterface::class, \DI\get(WelcomePopupService::class));
        $container->set(WelcomePopupService::class, \DI\autowire(WelcomePopupService::class));

        $this->loadViews('Resources/views', 'welcome-popup');
        $this->loadScss('Resources/assets/scss/welcome-popup.scss');

        $this->loadPackage(new WelcomePopupAdminPackage());

        if (!is_admin_path()) {
            $this->registerPopupToFooter($container);
        }
    }

    public function register(\DI\Container $container): void
    {
    }

    protected function registerPopupToFooter(\DI\Container $container): void
    {
        template()->prependToSectionDeferred('footer', static function () use ($container) {
            $service = $container->get(WelcomePopupServiceInterface::class);
            $popup = $service->getActivePopup();

            if (!$popup) {
                return '';
            }

            return view('welcome-popup::popup', [
                'popup' => $popup,
                'service' => $service,
            ])->render();
        });
    }
}
