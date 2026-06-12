<?php

namespace Modules\Community\Filament;

use Coolsam\Modules\Concerns\ModuleFilamentPlugin;
use Filament\Contracts\Plugin;
use Filament\Panel;

class CommunityPlugin implements Plugin
{
    use ModuleFilamentPlugin;

    public function getModuleName(): string
    {
        return 'Community';
    }

    public function getId(): string
    {
        return 'community';
    }

    public function boot(Panel $panel): void
    {
        // TODO: Implement boot() method.
    }


    
}
