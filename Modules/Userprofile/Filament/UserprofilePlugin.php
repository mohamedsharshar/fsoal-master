<?php

namespace Modules\Userprofile\Filament;

use Coolsam\Modules\Concerns\ModuleFilamentPlugin;
use Filament\Contracts\Plugin;
use Filament\Panel;

class UserprofilePlugin implements Plugin
{
    use ModuleFilamentPlugin;

    public function getModuleName(): string
    {
        return 'Userprofile';
    }

    public function getId(): string
    {
        return 'userprofile';
    }

    public function boot(Panel $panel): void
    {
        // TODO: Implement boot() method.
    }


    
}
