<?php

namespace Flute\Modules\WelcomePopup;

use Flute\Core\Database\Entities\Permission;
use Flute\Core\ModulesManager\ModuleInformation;
use Flute\Core\Support\AbstractModuleInstaller;

class Installer extends AbstractModuleInstaller
{
    public function install(ModuleInformation &$module): bool
    {
        $permission = Permission::findOne(['name' => 'admin.welcome_popup']);

        if (!$permission) {
            $permission = new Permission();
            $permission->name = 'admin.welcome_popup';
            $permission->desc = 'welcome_popup.admin.permission';
            $permission->save();
        }

        return true;
    }

    public function uninstall(ModuleInformation &$module): bool
    {
        $permission = Permission::findOne(['name' => 'admin.welcome_popup']);

        if ($permission) {
            $permission->delete();
        }

        return true;
    }
}
