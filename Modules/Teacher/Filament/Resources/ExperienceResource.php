<?php

namespace Modules\Teacher\Filament\Resources;

use Modules\Teacher\Filament\Resources\TeacherExperienceResource\Pages;
use Modules\Teacher\Filament\Resources\TeacherExperienceResource\RelationManagers;
use App\Models\UserDocument;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Support\RawJs;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
use Modules\Teacher\Filament\Clusters\Settings;
use Modules\Teacher\Filament\Resources\ExperienceResource\Pages\ManageExperiences;
use Modules\Teacher\Filament\Widgets\ProfileProgressWidget;

class ExperienceResource extends Resource
{
    protected static ?int $navigationSort = 3;

    protected static ?string $model = UserDocument::class;

    // protected static ?string $cluster = Settings::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationLabel(): string
    {
        return __('ms_lang.learning_experiences');
    }
    public static function getModelLabel(): string
    {
        return __('ms_lang.learning_experiences');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.learning_experiences');
    }


      public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('user_id')
                    ->default(fn() => Auth::id()),
                Select::make('category')
                    ->label(__('ms_lang.experience_category'))
                    ->options([
                        'education' => __('ms_lang.education'),
                        'teaching' => __('ms_lang.teaching_experience'),
                        'certification' => __('ms_lang.certification'),
                    ])
                    ->required()
                    ->columnSpan(2),

                TextInput::make('name.ar')
                    ->label(__('ms_lang.title'))
                    ->placeholder(__('ms_lang.example_english_BSc'))
                    ->required()

                    ->columnSpan(2)
                    ->hint(''),
                // Removed: ->maxLength(150)

                TextInput::make('institution')
                    ->label(__('ms_lang.institution_organization'))
                    ->required()
                    ->placeholder(__('ms_lang.exmaple_x_faculty'))
                    ->columnSpan(2),
                // Removed: ->maxLength(150)

                TextInput::make('location')
                    ->label(__('ms_lang.location_city_country'))
                    ->placeholder(__('ms_lang.example_alex'))
                    ->columnSpan(2),
                // Removed: ->maxLength(100)

                Select::make('start_date')
                    ->label(__('ms_lang.start_date'))
                    ->required()
                    ->options(function () {
                        $years = [];
                        for ($i = 1990; $i <= (int) now()->format('Y'); $i++) {
                            $years[$i] = $i;
                        };

                        return $years;
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->columnSpan(2),

                Select::make('end_date')
                    ->label(__('ms_lang.end_date'))
                    ->native(false)
                    ->options(function (Get $get) {
                        $years = [];
                        for ($i = ($get('start_date') ?: 1990); $i <= (int) now()->format('Y'); $i++) {
                            $years[$i] = $i;
                        };

                        return $years;
                    })
                    ->preload()
                    ->searchable()
                    ->columnSpan(2)
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label(__('ms_lang.description_ar'))
                    ->rows(4)
                    ->placeholder(__('ms_lang.description'))
                    ->maxLength(500)
                    ->columnSpan(4)
                    ->hint(null), // This removes counter from Textarea

                FileUpload::make('file')
                    ->label(__('ms_lang.attachment'))
                    ->acceptedFileTypes(['image/*', 'application/pdf'])
                    ->maxSize(20480)
                    ->downloadable()
                    ->disk('public')
                    ->columnSpan(4),
            ])
            ->columns(4);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->where('user_id', Auth::id()))
            ->columns([
                TextColumn::make('name')
                    ->label(__('ms_lang.title'))
                    ->alignment('center')
                    ->sortable(),

                TextColumn::make('institution')
                    ->label(__('ms_lang.institution_organization'))
                    ->sortable()
                    ->alignment('center')
                    ->wrap(),
                TextColumn::make('location')
                    ->label(__('ms_lang.location'))
                    ->sortable()
                    ->alignment('center')
                    ->wrap(),
                TextColumn::make('start_end_date')
                    ->label(__('ms_lang.time_duration'))
                    ->sortable()
                    ->alignment('center')
                    ->state(function ($record) {
                        $startYear = $record->start_date;
                        $endYear = $record->is_current
                            ? __('ms_lang.present')
                            : $record->end_date;
                        // $startYear = parseDate($record->start_date)->format('Y');
                        // $endYear = $record->is_current
                        //     ? __('ms_lang.present')
                        //     : parseDate($record->end_date)->format('Y');
                        return "$startYear - $endYear";
                    }),

                TextColumn::make('file')
                    ->label(__('ms_lang.attachment'))
                    ->formatStateUsing(fn($state) => $state ? __('ms_lang.available') : __('ms_lang.not_available'))
                    ->alignment('center')
                    ->sortable(),



            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('')
                    ->icon('heroicon-o-pencil-square')
                    ->extraAttributes([
                        'class' => 'border rounded-md p-2',
                        'style' => '
            display:inline-flex;
            align-items:center;
            justify-content:center;
            color:#000 !important;
            font-size:28px !important;
        ',
                    ])
                    ->iconButton()
                    ->after(function ($record, $livewire) {
                        $livewire->dispatch('record-saved-successfully');
                    }),

                Tables\Actions\DeleteAction::make()
                    ->modalHeading('')
                    ->modalDescription('')
                    ->modalIcon('heroicon-o-exclamation-triangle')
                    ->modalIconColor('danger')
                    ->modalContent(function ($record) {
                        if ($record->file && str_contains($record->file, ['.jpg', '.jpeg', '.png', '.gif'])) {
                            return view('teacher::filament.experiences.delete-modal', [
                                'record' => $record,
                            ]);
                        }

                        return view('teacher::filament.experiences.delete-modal', [
                            'record' => null,
                        ]);
                    })
                    ->label('')
                    ->icon('heroicon-o-trash')
                    ->extraAttributes([
                        'class' => 'border rounded-md p-2',
                        'style' => '
                                    display:inline-flex;
                                    align-items:center;
                                    justify-content:center;
                                    margin-left:6px;
                                    margin-right:5px;
                                    color:#000 !important;
                                    font-size:28px !important;
                                ',
                    ])
                    ->iconButton(),



            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageExperiences::route('/'),
        ];
    }

    protected function getSavedNotificationMessage(): ?string
    {
        return null;
    }

    protected function getDeletedNotificationMessage(): ?string
    {
        return null;
    }
}
