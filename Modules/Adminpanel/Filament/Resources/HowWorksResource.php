<?php

namespace Modules\Adminpanel\Filament\Resources;

use App\Models\ArtMins;
use Modules\Adminpanel\Filament\Resources\HowWorksResource\Pages;
use Modules\Adminpanel\Filament\Resources\HowWorksResource\RelationManagers;
use App\Models\HowWorks;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HowWorksResource extends Resource
{
    protected static ?string $model = ArtMins::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Hidden::make('type')
                            ->default(1),
                        Forms\Components\TextInput::make('title.en')
                            ->label(__("ms_lang.Name (English)"))
                            ->required(),
                        Forms\Components\TextInput::make('title.ar')
                            ->label(__("ms_lang.Name (Arabic)"))
                            ->required(),

                        Forms\Components\Textarea::make('description.en')
                            ->label(__("ms_lang.description_en"))
                            ->required(),
                        Forms\Components\Textarea::make('description.ar')
                            ->label(__("ms_lang.description_ar"))
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->label(__("ms_lang.Status"))
                            ->options([
                                1 => __("ms_lang.Active"),
                                0 => __("ms_lang.Inactive"),
                            ])
                            ->required(),

                        \Filament\Forms\Components\SpatieMediaLibraryFileUpload::make('how_it_works_image')
                            ->label(__('ms_lang.Image'))
                            ->collection('how_it_works_image')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull()
                            ->rules(['file', 'max:10240'])
                            ->validationMessages([
                                'mimetypes' => 'نوع الملف غير مسموح به',
                                'max' => 'حجم الملف يجب أن لا يتجاوز 10 ميجابايت'
                            ]),
                    ])
                    ->columns(2),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->where('type', ArtMins::HOWITWORKS))
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label(__('ms_lang.Image'))
                    ->getStateUsing(function (ArtMins $record) {
                        return $record->getFirstMediaUrl('how_it_works_image', 'thumb');
                    })
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.title'))
                    ->formatStateUsing(fn($state, $record) =>
                    $record->getTranslation('title', app()->getLocale()))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label(__('ms_lang.description'))
                    ->formatStateUsing(fn($state, $record) =>
                    $record->getTranslation('description', app()->getLocale()))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label(__("ms_lang.Status"))
                    ->formatStateUsing(fn($state) => match ($state) {
                        1 => __("ms_lang.Active"),
                        0 => __("ms_lang.Inactive"),
                        default => $state,
                    })
                    ->colors([
                        'success' =>  1,
                        'danger' =>   0,
                    ]),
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
            'index' => Pages\ListHowWorks::route('/'),
            'create' => Pages\CreateHowWorks::route('/create'),
            'edit' => Pages\EditHowWorks::route('/{record}/edit'),
        ];
    }



    public static function getBreadCrumb(): string
    {
        return __('ms_lang.how_works');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.how_works');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.how_works');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.how_works');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.how_works');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.how_works');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.site_Management');
    }

    protected static ?int $navigationSort = 1;

    public static function getGloballySearchableAttributes(): array
    {
        return ['title'];
    }
}
