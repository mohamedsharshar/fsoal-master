<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\StaticPageResource\Pages;
use App\Models\StaticPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StaticPageResource extends Resource
{
    protected static ?string $model = StaticPage::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'سياسات الموقع';
    protected static ?string $navigationGroup = 'إعدادات المنصة';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label(__('ms_lang.Page Name (Arabic)'))
                    ->required(),
                Forms\Components\TextInput::make('name_en')
                    ->label(__('ms_lang.Page Name (English)'))
                    ->required(),
                Forms\Components\RichEditor::make('details')
                    ->label(__('ms_lang.Content (Arabic)'))
                    ->required(),
                Forms\Components\RichEditor::make('details_en')
                    ->label(__('ms_lang.Content (English)'))
                    ->required(),
                Forms\Components\Toggle::make('is_active')
                    ->label(__('ms_lang.Active'))
                    ->inline(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Page Name (Arabic)'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label(__('ms_lang.Page Name (English)'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('details')
                    ->label(__('ms_lang.Description'))
                    ->formatStateUsing(fn ($state, $record) => app()->getLocale() === 'ar' ? $record->details : $record->details_en)
                    ->limit(50),

                Tables\Columns\BadgeColumn::make('is_active')
                    ->label(__('ms_lang.Active'))
                    ->formatStateUsing(fn ($state) => $state === 'Y' ? __('ms_lang.Yes') : __('ms_lang.No'))
                    ->colors([
                        'success' => 'Y',
                        'danger' => 'N',
                    ])
                    ->icons([
                        'Y' => 'heroicon-o-check-circle',
                        'N' => 'heroicon-o-x-circle',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStaticPages::route('/'),
            'edit' => Pages\EditStaticPage::route('/{record}/edit'),
        ];
    }

    public static function getPluralModelLabel(): string
    {
        return __("ms_lang.Site Policies");
    }

    public static function getModelLabel(): string
    {
        return __("ms_lang.Policy");
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'name_en'];
    }
} 