<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\StatisticResource\Pages;
use Modules\Adminpanel\Filament\Resources\StatisticResource\RelationManagers;
use App\Models\Statistic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\KeyValue;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;

class StatisticResource extends Resource
{
    protected static ?string $model = Statistic::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
            return $form
        ->schema([
          
            Forms\Components\TextInput::make('title.ar')
                ->label('title (Arabic)')
                ->required()
                ->maxLength(255),
                
          
              Forms\Components\TextInput::make('title.en')
                ->label('title (English)')
                ->required()
                ->maxLength(255),
              

             Forms\Components\TextInput::make('description.ar')
                ->label('description (Arabic)')
                ->required()
                ->maxLength(255),
              

            Forms\Components\TextInput::make('percent')
                ->label('percent')
                ->required()
                ->maxLength(255),
              

            Forms\Components\FileUpload::make('img')
                ->label('Image')
                ->disk('public')
                ->directory('')
                ->image(),

                Forms\Components\Toggle::make('status')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
      return $table
        ->columns([
            TextColumn::make('title')->label('Title')
            ->formatStateUsing(fn ($state, $record) => 
            $record->title[app()->getLocale()] ?? '')
            ->searchable(),
            TextColumn::make('description')->label('description')
            ->formatStateUsing(fn ($state, $record) => 
            $record->description[app()->getLocale()] ?? '')
            ->searchable(),
            TextColumn::make('percent')->label('Percent')->sortable(),
            ImageColumn::make('img')->label('Image'),
            IconColumn::make('status')
                ->boolean()
                ->label('Active'),
        ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListStatistics::route('/'),
            'create' => Pages\CreateStatistic::route('/create'),
            'edit' => Pages\EditStatistic::route('/{record}/edit'),
        ];
    }
}
