<?php

namespace Modules\Adminpanel\Filament\Resources;

use App\Models\Testimonial;
use Modules\Adminpanel\Filament\Resources\TestimonialsResource\Pages;
use Modules\Adminpanel\Filament\Resources\TestimonialsResource\RelationManagers;
use App\Models\Testimonials;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use PHPUnit\Event\Code\Test;
use Illuminate\Support\Str;

class TestimonialsResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([

                        Forms\Components\TextInput::make('name.en')
                            ->label(__("ms_lang.Name (English)"))
                            ->required(),
                        Forms\Components\TextInput::make('name.ar')
                            ->label(__("ms_lang.Name (Arabic)"))
                            ->required(),
                        Forms\Components\TextInput::make('position.en')
                            ->label(__("ms_lang.btn_title_en"))
                            ->required(),
                        Forms\Components\TextInput::make('position.ar')
                            ->label(__("ms_lang.btn_title_ar"))
                            ->required(),
                        Forms\Components\TextInput::make('description.en')
                            ->label(__("ms_lang.description_en"))
                            ->required(),
                        Forms\Components\TextInput::make('description.ar')
                            ->label(__("ms_lang.description_ar"))
                            ->required(),

                        \Filament\Forms\Components\SpatieMediaLibraryFileUpload::make('tetstimonial_image')
                            ->label(__('ms_lang.banner'))
                            ->collection('tetstimonial_image')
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

            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label(__('ms_lang.Image'))
                    ->getStateUsing(function (Testimonial $record) {
                        return $record->getFirstMediaUrl('tetstimonial_image', 'thumb');
                    })
                    ->circular(),


                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.name'))
                    ->formatStateUsing(
                        fn($state, $record) =>
                        Str::limit(strip_tags($record->getTranslation('name', app()->getLocale())), 100)
                    )
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('position')
                    ->label(__('ms_lang.position'))
                    ->formatStateUsing(
                        fn($state, $record) =>
                        Str::limit(strip_tags($record->getTranslation('position', app()->getLocale())), 100)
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonials::route('/create'),
            'edit' => Pages\EditTestimonials::route('/{record}/edit'),
        ];
    }


    public static function getBreadCrumb(): string
    {
        return __('ms_lang.testimonials');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.testimonials');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.testimonials');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.testimonials');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.testimonials');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.testimonials');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.site_Management');
    }

    protected static ?int $navigationSort = 2;

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }
}
