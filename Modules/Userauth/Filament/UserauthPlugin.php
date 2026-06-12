<?php

namespace Modules\Userauth\Filament;

use Coolsam\Modules\Concerns\ModuleFilamentPlugin;
use Filament\Contracts\Plugin;
use Filament\Panel;

class UserauthPlugin implements Plugin
{
    use ModuleFilamentPlugin;

    public function getModuleName(): string
    {
        return 'Userauth';
    }

    public function getId(): string
    {
        return 'userauth';
    }

    public function boot(Panel $panel): void
    {
        // TODO: Implement boot() method.
    }


    
}
