<?php

namespace Modules\Notification\Filament;

use Coolsam\Modules\Concerns\ModuleFilamentPlugin;
use Filament\Contracts\Plugin;
use Filament\Panel;

class NotificationPlugin implements Plugin
{
    use ModuleFilamentPlugin;

    public function getModuleName(): string
    {
        return 'Notification';
    }

    public function getId(): string
    {
        return 'notification';
    }

    public function boot(Panel $panel): void
    {
        // TODO: Implement boot() method.
    }


    
}
