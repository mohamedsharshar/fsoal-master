<?php

namespace Modules\Teacher\Filament\Resources\TeacherProfileResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AddressesRelationManager extends RelationManager
{
    protected static string $relationship = 'addresses';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                 Forms\Components\Select::make('label')->options([
                'home' => __('ms_lang.home'),
                'office' => __('ms_lang.office'),
                'other' => __('ms_lang.other'),
            ])->required(),

            Forms\Components\TextInput::make('address_line_1')->required()->maxLength(255),
            Forms\Components\TextInput::make('address_line_2')->maxLength(255),
            Forms\Components\TextInput::make('city')->required()->maxLength(100),
            Forms\Components\TextInput::make('state')->maxLength(100),
            Forms\Components\TextInput::make('postal_code')->maxLength(20),

            Forms\Components\Select::make('country_id')
                ->relationship('country', 'name')
                ->searchable()
                ->preload()
                ->required(),

            \Ysfkaya\FilamentPhoneInput\Forms\PhoneInput::make('phone'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('address_line1')
            ->columns([
                Tables\Columns\TextColumn::make('address_line1'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
