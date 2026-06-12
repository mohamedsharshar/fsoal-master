<?php

namespace Modules\Adminpanel\Filament\Resources;

use App\Models\Banner;
use Modules\Adminpanel\Filament\Resources\BannersResource\Pages;
use Modules\Adminpanel\Filament\Resources\BannersResource\RelationManagers;
use App\Models\Banners;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class BannersResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([

                        Forms\Components\TextInput::make('title.en')
                            ->label(__("ms_lang.Name (English)"))
                            ->required(),
                        Forms\Components\TextInput::make('title.ar')
                            ->label(__("ms_lang.Name (Arabic)"))
                            ->required(),

                        Forms\Components\TextInput::make('description.en')
                            ->label(__("ms_lang.description_en"))
                            ->required(),
                        Forms\Components\TextInput::make('description.ar')
                            ->label(__("ms_lang.description_ar"))
                            ->required(),


                        Forms\Components\Select::make('status')
                            ->label(__("ms_lang.Status"))
                            ->options([
                                1 => __("ms_lang.Active"),
                                0 => __("ms_lang.Inactive"),
                            ])
                            ->required(),


                        Forms\Components\TextInput::make('btn_title.en')
                            ->label(__("ms_lang.btn_title_en"))
                            ->required(),
                        Forms\Components\TextInput::make('btn_title.ar')
                            ->label(__("ms_lang.btn_title_ar"))
                            ->required(),
                        Forms\Components\TextInput::make('btn_link')
                            ->label(__("ms_lang.link")),

                        \Filament\Forms\Components\SpatieMediaLibraryFileUpload::make('banner')
                            ->label(__('ms_lang.banner'))
                            ->collection('banner')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull()
                            ->rules(['file', 'max:10240'])
                            ->validationMessages([
                                'mimetypes' => 'نوع الملف غير مسموح به',
                                'max' => 'حجم الملف يجب أن لا يتجاوز 10 ميجابايت'
                            ]),


                        \Filament\Forms\Components\SpatieMediaLibraryFileUpload::make('banner_shape')
                            ->label(__('ms_lang.banner_shape'))
                            ->collection('banner_shape')
                            ->openable()
                            ->multiple()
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

            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label(__('ms_lang.Image'))
                    ->getStateUsing(function (Banner $record) {
                        return $record->getFirstMediaUrl('banner', 'thumb');
                    })
                    ->circular(),



                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.title'))
                    ->formatStateUsing(
                        fn($state, $record) =>
                        Str::limit(strip_tags($record->getTranslation('title', app()->getLocale())), 100)
                    )
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label(__('ms_lang.description'))
                    ->formatStateUsing(
                        fn($state, $record) =>
                        Str::limit(strip_tags($record->getTranslation('description', app()->getLocale())), 100)
                    )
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanners::route('/create'),
            'edit' => Pages\EditBanners::route('/{record}/edit'),
        ];
    }


    public static function getBreadCrumb(): string
    {
        return __('ms_lang.banners');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.banners');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.banners');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.banners');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.banners');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.banners');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.site_Management');
    }

    protected static ?int $navigationSort = 2;

    public static function getGloballySearchableAttributes(): array
    {
        return ['title'];
    }
}
