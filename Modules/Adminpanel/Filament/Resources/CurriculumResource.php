<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\CurriculumResource\Pages;
use Modules\Admin\Filament\Resources\CurriculumResource\RelationManagers;
use App\Models\Curriculum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CurriculumResource extends Resource
{
    protected static ?string $model = Curriculum::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  


    
    public static function form(Form $form): Form
    {
            return $form
                ->schema([
                    Forms\Components\TextInput::make('name.en')
                        ->label(__("ms_lang.Name (English)"))
                        ->required(),

                    Forms\Components\TextInput::make('name.ar')
                        ->label(__("ms_lang.Name (Arabic)"))
                        ->required(),

                    Forms\Components\Textarea::make('description.en')
                        ->label(__("ms_lang.description_en")),

                    Forms\Components\Textarea::make('description.ar')
                        ->label(__("ms_lang.description_ar")),

                    Forms\Components\Select::make('stage_id')
                        ->label(__("ms_lang.stage"))
                        ->relationship('stage', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                

                Forms\Components\Select::make('status')
                    ->label(__("ms_lang.Status"))
                    ->options([
                          Curriculum::STATUS_ACTIVE => __("ms_lang.Active"),
                          Curriculum::STATUS_INACTIVE => __("ms_lang.Inactive"),
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
         
            Tables\Columns\TextColumn::make('serial')
                ->label('#')
                ->state(function ($record, $livewire, $rowLoop) {
                    return $rowLoop->iteration;
                }),
                
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Name'))
                    ->formatStateUsing(fn ($state, $record) => 
                    $record->getTranslation('name', app()->getLocale()))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label(__('ms_lang.description'))
                    ->formatStateUsing(fn ($state, $record) =>
                     $record->getTranslation('description', app()->getLocale()))
                    ->searchable()
                    ->sortable(),



                Tables\Columns\BadgeColumn::make('status')
                    ->label(__("ms_lang.Status"))
                    ->formatStateUsing(fn ($state) => match ($state) {
                          Curriculum::STATUS_ACTIVE => __("ms_lang.Active"),
                          Curriculum::STATUS_INACTIVE => __("ms_lang.Inactive"),
                        default => $state,
                    })
                    ->colors([
                        'success' =>  Curriculum::STATUS_ACTIVE,
                        'danger' =>   Curriculum::STATUS_INACTIVE,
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
            'index' => Pages\ListCurriculums::route('/'),
            // 'create' => Pages\CreateCurriculum::route('/create'),
            // 'edit' => Pages\EditCurriculum::route('/{record}/edit'),
        ];
    }




  public static function getBreadCrumb(): string
    {
        return __('ms_lang.curricul');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.curriculums');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.curriculums');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.curriculum');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.curriculums');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.curriculums');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Subjects Management');
    }

      protected static ?int $navigationSort = 2;

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }

    





}
