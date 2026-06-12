<?php

namespace Modules\Userprofile\Filament\Resources;

use Modules\Userprofile\Filament\Resources\ManagerResource\Pages;
use Modules\Userprofile\Filament\Resources\ManagerResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManagerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('ms_lang.name_ar'))
                    ->required()
                    ->validationMessages([
                        'required' => __('validation.name.required'),
                    ]),

                TextInput::make('name_en')
                    ->label(__('ms_lang.name_en'))
                    //->required()
                    ->validationMessages([
                        'required' => __('validation.name_en.required'),
                    ]),

                TextInput::make('email')
                    ->label(__('ms_lang.email'))
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->validationMessages([
                        'required' => __('validation.email.required'),
                        'email' => __('validation.email.email'),
                        'unique' => __('validation.email.unique'),
                    ]),

                TextInput::make('password')
                    ->label(__('ms_lang.password'))
                    ->password()
                    ->required(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                    ->dehydrateStateUsing(fn($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn($state) => filled($state))
                    ->validationMessages([
                        'required' => __('validation.password.required'),
                        'min' => __('validation.password.min'),
                    ]),

                Select::make('gender')
                    ->label(__('ms_lang.gender'))
                    ->required()
                    ->options([
                        'male' => __('ms_lang.male'),
                        'female' => __('ms_lang.female'),
                    ])
                    ->validationMessages([
                        'required' => __('validation.gender.required'),
                    ]),

                Select::make('roles')
                    ->relationship('roles', 'name')
                    // ->multiple()
                    ->preload()
                    ->searchable()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn($query) => $query->whereNotIn('role_id', [User::PARENT, User::TEACHER, User::STUDENT])
            )
            ->columns([
                TextColumn::make('name')
                    ->label(__('ms_lang.name')),
                TextColumn::make('email')
                    ->label(__('ms_lang.email')),
                TextColumn::make('phone')
                    ->label(__('ms_lang.phone')),
                TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at')),
                TextColumn::make('roles.name')
                    ->label(__('ms_lang.role')),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                ActionGroup::make([
                    ActionGroup::make([
                        Tables\Actions\ViewAction::make()
                            ->disabled(fn($record) => $record->role_id == User::SUPER_ADMIN),
                    ])
                        ->dropdown(false),
                    ActionGroup::make([
                        Tables\Actions\EditAction::make()
                            ->disabled(fn($record) => $record->role_id == User::SUPER_ADMIN),
                    ])
                        ->dropdown(false),
                    ActionGroup::make([
                        Tables\Actions\DeleteAction::make()
                            ->disabled(fn($record) => $record->role_id == User::SUPER_ADMIN),
                    ])
                        ->dropdown(false),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListManagers::route('/'),
            // 'create' => Pages\CreateManager::route('/create'),
            // 'view' => Pages\ViewManager::route('/{record}'),
            // 'edit' => Pages\EditManager::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.user_management');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.managers');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.manager');
    }
    public static function getPluralLabel(): string
    {
        return __('ms_lang.managers');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.managers');
    }

    public static function getNavigationBadge(): ?string
    {
        $count = User::whereNotIn('role_id', [User::PARENT, User::STUDENT, User::TEACHER])
            ->count();
        return $count > 0 ? (string) $count : 0;
    }

    public static function getNavigationBadgeColor(): string | null
    {
        return 'success';
    }
}
