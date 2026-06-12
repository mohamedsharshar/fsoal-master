<?php

namespace Modules\Admin\Filament\Resources;

use App\Models\Skill;
use Modules\Admin\Filament\Resources\SkillsResource\Pages;
use Modules\Admin\Filament\Resources\SkillsResource\RelationManagers;
use App\Models\Skills;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SkillsResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('parent_id')
                    ->relationship(
                        name: 'parent',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query->whereNull('parent_id')
                    )
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->label(__('ms_lang.Name'))
                    ->required(),

                Hidden::make('type')->default('null'),
                Hidden::make('type_en')->default('null'),
                Hidden::make('name_en')->default('null'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Name'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('parent.name')
                    ->label(__('ms_lang.Parent'))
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSkills::route('/'),
        ];
    }


    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.skills');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.skills');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.profile');
    }
}
