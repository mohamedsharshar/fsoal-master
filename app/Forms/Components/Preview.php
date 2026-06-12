<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Component;

class Preview extends Component
{
    protected string $view = 'forms.components.preview';

    public static function make(): static
    {
        return app(static::class);
    }

}
