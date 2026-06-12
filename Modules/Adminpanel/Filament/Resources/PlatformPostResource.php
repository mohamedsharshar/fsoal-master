<?php

namespace Modules\Adminpanel\Filament\Resources;

use Illuminate\Support\Str;
use Modules\Adminpanel\Filament\Resources\PlatformPostResource\Pages;
use Modules\Admin\Filament\Resources\PlatformPostResource\RelationManagers;
use App\Models\PlatformPost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Enums\FiltersLayout;

class PlatformPostResource extends Resource
{
    protected static ?string $model = PlatformPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('ms_lang.Post Details'))
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title.en')
                            ->label(__('ms_lang.Name (English)'))
                            ->required(),
                        Forms\Components\TextInput::make('title.ar')
                            ->label(__('ms_lang.Name (Arabic)'))
                            ->required(),

                        Forms\Components\RichEditor::make('content.en')
                            ->label(__('ms_lang.Content (English)'))
                            ->required(),
                        Forms\Components\RichEditor::make('content.ar')
                            ->label(__('ms_lang.Content (Arabic)'))
                            ->required(),

                        SpatieMediaLibraryFileUpload::make('cover_image')
                            ->label(__('ms_lang.Cover Image'))
                            ->collection('cover_images')
                            ->image()
                            ->required(),
                        Forms\Components\Select::make('category_id')
                            ->label(__('ms_lang.Category'))
                            ->searchable()
                            ->preload()
                            ->relationship(
                                'category',
                                'name',
                                fn($query) => $query->where('type', 'post')
                            )
                            ->required(),
                        Forms\Components\DatePicker::make('published_at')
                            ->label(__('ms_lang.Published'))
                            ->default(now()->toDateString()),
                        Forms\Components\Select::make('status')
                            ->label(__('ms_lang.Status'))
                            ->options(PlatformPost::statuses())
                            ->default(PlatformPost::STATUS_DRAFT)
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.Name'))
                    ->formatStateUsing(fn($state, $record) => $record->getTranslation('title', app()->getLocale()))
                    ->searchable(),
                Tables\Columns\TextColumn::make('content')
                    ->label(__('ms_lang.Content'))
                    ->formatStateUsing(function ($state, $record) {
                        $html = $record->getTranslation('content', app()->getLocale());
                        $plainText = strip_tags($html); // إزالة HTML
                        return Str::limit($plainText, 50); // قص النص بعد التنظيف
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('ms_lang.Status'))
                    ->formatStateUsing(fn($state) => PlatformPost::statuses()[$state] ?? '-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label(__('ms_lang.Published'))
                    ->date('Y-m-d')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('published_at')
                    ->form([
                        Forms\Components\DatePicker::make('published_at'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return isset($data['published_at']) && $data['published_at']
                            ? $query->whereDate('published_at', $data['published_at'])
                            : $query;
                    }),
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.Status'))
                    ->options(PlatformPost::statuses()),
            ], layout: FiltersLayout::AboveContent)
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
            'index' => Pages\ListPlatformPosts::route('/'),
            'create' => Pages\CreatePlatformPost::route('/create'),
            'edit' => Pages\EditPlatformPost::route('/{record}/edit'),
        ];
    }


    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Platform Posts');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.Platform Posts');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Platform Settings');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title'];
    }

}
