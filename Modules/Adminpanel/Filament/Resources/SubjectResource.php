<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\SubjectResource\Pages;
use Modules\Admin\Filament\Resources\SubjectResource\RelationManagers;
use App\Models\Subject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubjectResource extends Resource
{
    protected static ?string $model = Subject::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name.en')
                    ->label(__("ms_lang.Name (English)"))
                    ->required(),
                Forms\Components\TextInput::make('name.ar')
                    ->label(__("ms_lang.Name (Arabic)"))
                    ->required(),

                Forms\Components\Textarea::make('description.en')
                    ->label(__("ms_lang.description_en"))
                    ->nullable(),

                Forms\Components\Textarea::make('description.ar')
                    ->label(__("ms_lang.description_ar"))
                    ->nullable(),

                forms\Components\Select::make('curriculum_id')
                    ->label(__("ms_lang.curriculum"))
                    ->relationship('curriculum', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label(__("ms_lang.Status"))
                    ->options([
                        Subject::STATUS_ACTIVE => __("ms_lang.Active"),
                        Subject::STATUS_INACTIVE => __("ms_lang.Inactive"),
                    ])
                    ->required(),

                \Filament\Forms\Components\SpatieMediaLibraryFileUpload::make(('subject_images'))
                    ->label(__('ms_lang.SubjectImage'))
                    ->collection('subject_images')
                    ->openable()
                    ->downloadable()
                    ->required()
                    ->columnSpanFull()
                    ->rules(['file', 'max:10240'])
                    ->validationMessages([
                        'mimetypes' => 'نوع الملف غير مسموح به',
                        'max' => 'حجم الملف يجب أن لا يتجاوز 10 ميجابايت'
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('serial')
                    ->label('#')
                    ->state(function ($record, $livewire, $rowLoop) {
                        return $rowLoop->iteration;
                    }),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Name'))
                    ->formatStateUsing(fn($state, $record) =>
                    $record->getTranslation('name', app()->getLocale()))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label(__('ms_lang.Description'))
                    ->formatStateUsing(fn($state, $record) =>
                    $record->getTranslation('description', app()->getLocale()))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('curriculum.name')
                    ->label(__('ms_lang.curriculum'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label(__("ms_lang.Status"))
                    ->formatStateUsing(fn($state) => match ($state) {
                        Subject::STATUS_ACTIVE => __("ms_lang.Active"),
                        Subject::STATUS_INACTIVE => __("ms_lang.Inactive"),
                        default => $state,
                    })
                    ->colors([
                        'success' => Subject::STATUS_ACTIVE,
                        'danger' => Subject::STATUS_INACTIVE,
                    ]),

                Tables\Columns\ImageColumn::make('image')
                    ->label(__('ms_lang.SubjectImage'))
                    ->getStateUsing(function (Subject $record) {
                        return $record->getFirstMediaUrl('subject_images', 'thumb');
                    })
                    ->circular(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubjects::route('/'),
            //   'create' => Pages\CreateSubject::route('/create'),
            //   'edit' => Pages\EditSubject::route('/{record}/edit'),
        ];
    }

    public static function getBreadCrumb(): string
    {
        return __('ms_lang.Subjects');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.Subjects');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.Subjects');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.Subject');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Subjects');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Subjects');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Subjects Management');
    }


    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }
}
