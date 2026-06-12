<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\ContactUsResource\Pages;
use Modules\Admin\Filament\Resources\ContactUsResource\RelationManagers;
use App\Models\ContactUs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactUsResource extends Resource
{
    protected static ?string $model = ContactUs::class;

    protected static ?string $navigationIcon = 'heroicon-s-envelope'; // اتصل بنا
    // protected static ?string $navigationGroup = 'الموقع';
    // protected static ?int $navigationSort = 18;

    public static function getModelLabel(): string
    {
        return __('ms_lang.contact_us');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.contact_us');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.contact_us');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('name')
                        ->label(__('ms_lang.name'))
                        ->required(),
                        Forms\Components\TextInput::make('email')
                            ->label(__('ms_lang.email'))
                            ->required(),
                ]),
                Forms\Components\TextInput::make('mobile')
                    ->label(__('ms_lang.phone'))
                    ->required(),
                Forms\Components\TextInput::make('subject')
                    ->label(__('ms_lang.subject'))
                    ->required(),
                Forms\Components\Textarea::make('message')
                    ->label(__('ms_lang.message'))
                    ->columnSpanFull()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label(__('ms_lang.id'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.name'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subject')
                    ->label(__('ms_lang.subject'))
                    ->sortable()
                    ->searchable()
                    ->default('----'),
                Tables\Columns\TextColumn::make('mobile')
                    ->label(__('ms_lang.phone'))
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(__('ms_lang.email'))
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\IconColumn::make('admin_view')
                    ->boolean()
                    ->label(__('ms_lang.admin_view'))
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('unread')
                    ->label(__('ms_lang.unread_messages'))
                    ->query(fn(Builder $query): Builder => $query->where('admin_view', false)),
                Tables\Filters\Filter::make('read')
                    ->label(__('ms_lang.read_messages'))
                    ->query(fn(Builder $query): Builder => $query->where('admin_view', true)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListContactUs::route('/'),
            'view' => Pages\ViewContactUs::route('/{record}')
            // 'create' => Pages\CreateContactUs::route('/create'),
            // 'edit' => Pages\EditContactUs::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
