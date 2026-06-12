<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\PostCategoryResource\Pages;
use Modules\Admin\Filament\Resources\PostCategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class PostCategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('ms_lang.Status'))
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label(__('ms_lang.Name (Arabic)'))
                                    ->required(),
                                TextInput::make('name_en')
                                    ->label(__('ms_lang.Name (English)'))
                                    ->required(),
                                Forms\Components\Toggle::make('status')
                                    ->label(__('ms_lang.Status'))
                                    ->default(Category::STATUS_ACTIVE)
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->inline(false)
                                    ->columnSpan(2),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('ms_lang.Name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_en')
                    ->label(__('ms_lang.Name (English)'))
                    ->searchable()
                    ->sortable(),
            
                BadgeColumn::make('status')
                    ->label(__('ms_lang.Status'))
                    ->formatStateUsing(fn ($state) => $state ? __('ms_lang.Active') : __('ms_lang.Inactive'))
                    ->colors([
                        'success' => Category::STATUS_ACTIVE,
                        'danger' => Category::STATUS_INACTIVE,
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
            'index' => Pages\ListPostCategories::route('/'),
            'create' => Pages\CreatePostCategory::route('/create'),
            'edit' => Pages\EditPostCategory::route('/{record}/edit'),
        ];
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Posts Categories');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.Posts Category');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Platform Settings');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', 'post');
    }

    public static function getNavigationBadgeColor(): string | null
    {
        $count = Category::count();
        return $count > 0 ? 'success' : 'gray';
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