<?php

namespace Modules\Teacher\Filament;

use Coolsam\Modules\Concerns\ModuleFilamentPlugin;
use Filament\Contracts\Plugin;
use Filament\Panel;

class TeacherPlugin implements Plugin
{
    use ModuleFilamentPlugin;

    public function getModuleName(): string
    {
        return 'Teacher';
    }

    public function getId(): string
    {
        return 'teacher';
    }

    public function boot(Panel $panel): void
    {
        // TODO: Implement boot() method.
    }


    
}
