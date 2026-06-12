<?php

namespace Modules\Teacher\Filament\Components;

use App\Models\Question;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class OptionsForm extends Field implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'teacher::filament.forms.options-form';

    public ?Get $get = null;

    public array $options = [
        [
            'id' => null,
            'option_text' => '',
            'img' => '',
            'is_correct' => 0
        ],
    ];

    
}
