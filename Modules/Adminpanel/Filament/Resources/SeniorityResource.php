<?php

namespace Modules\Adminpanel\Filament\Resources;

use Filament\Support\Facades\FilamentIcon;
use Modules\Adminpanel\Filament\Resources\SeniorityResource\Pages;
use Modules\Adminpanel\Filament\Resources\SeniorityResource\RelationManagers;
use App\Models\Seniority;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Schmeits\FilamentCharacterCounter\Forms\Components\Textarea;
use Schmeits\FilamentCharacterCounter\Forms\Components\TextInput;

class SeniorityResource extends Resource
{
    protected static ?string $model = Seniority::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('ms_lang.name'))
                            ->required()
                            ->readOnlyOn('edit')
                            ->maxLength(255),
                        TextInput::make('display_name.ar')
                            ->label(__('ms_lang.display_name_ar'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('display_name.en')
                            ->label(__('ms_lang.display_name_en'))
                            ->required()
                            ->maxLength(255),
                    ]),
                Textarea::make('description')
                    ->label(__('ms_lang.description'))
                    ->columnSpanFull()
                    ->maxLength(1000),
                Forms\Components\Repeater::make('eligibility_rules')
                    ->label(__('ms_lang.eligibility_rules'))
                    ->columns(3)
                    ->schema([
                        Select::make('field')
                            ->label(__('ms_lang.field'))
                            ->options([
                                'sessions' => __('ms_lang.sessions_completed'),
                                'rating' => __('ms_lang.average_rating'),
                                'years' => __('ms_lang.years_of_service'),
                                'courses' => __('ms_lang.courses_completed'),
                            ])
                            ->searchable()
                            ->required(),

                        Select::make('operator')
                            ->label(__('ms_lang.type'))
                            ->searchable()
                            ->preload()
                            ->options([
                                '>=' => __('ms_lang.minimum'),
                                '<=' => __('ms_lang.maximum'),
                                '='  => __('ms_lang.equal_to'),
                            ])
                            ->required(),

                        TextInput::make('value')
                            ->label(__('ms_lang.value'))
                            ->numeric()
                            ->step(0.25)
                            ->required(),
                    ])
                    ->columnSpanFull()
                    ->default(null)
                    ->nullable(),
                Forms\Components\TextInput::make('order')
                    ->label(__('ms_lang.order'))
                    ->numeric()
                    ->default(fn() => Seniority::active()->max('order') + 1)
                    ->required(),
                Forms\Components\Toggle::make('is_active')
                    ->label(__('ms_lang.is_active'))
                    ->required()
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('display_name.ar')
                    ->label(__('ms_lang.display_name_ar'))
                    ->searchable()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('display_name.en')
                    ->label(__('ms_lang.display_name_en'))
                    ->searchable()
                    ->alignCenter(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.is_active'))
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn(Seniority $record) => $record->users()->exists()),
                Tables\Actions\Action::make('undeletable')
                    ->label(__('filament-actions::delete.single.label'))
                    ->icon(FilamentIcon::resolve('actions::delete-action') ?? 'heroicon-m-trash')
                    ->modalIcon(FilamentIcon::resolve('actions::delete-action.modal') ?? 'heroicon-o-trash')
                    ->visible(fn(Seniority $record) => $record->users()->exists())
                    ->modalHeading(__('ms_lang.cannot_delete_seniority'))
                    ->modalDescription(fn($record) => __('ms_lang.seniority_assigned_users_warning', ['count' => $record->users()->count()]))
                    ->action(fn(Seniority $record) => null),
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
            'index' => Pages\ListSeniorities::route('/'),
            'create' => Pages\CreateSeniority::route('/create'),
            'view' => Pages\ViewSeniority::route('/{record}'),
            'edit' => Pages\EditSeniority::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Platform Settings');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.seniorities');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.seniority');
    }
}
