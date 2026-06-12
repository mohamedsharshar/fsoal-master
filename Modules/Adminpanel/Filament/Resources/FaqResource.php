<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\FaqResource\Pages;
use Modules\Adminpanel\Filament\Resources\FaqResource\RelationManagers;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
public static function getNavigationLabel(): string
{
    return __('ms_lang.static_page_setting');
}
public static function getLabel(): string
{
    return __('ms_lang.static_page_setting');
}

    public static function getPluralLabel(): string
    {
        return __('ms_lang.static_page_setting');
    }
    public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Question in Arabic
            Forms\Components\TextInput::make('question.ar')
                ->label('Question (Arabic)')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            // Question in English
            Forms\Components\TextInput::make('question.en')
                ->label('Question (English)')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            // Answer in Arabic
            Forms\Components\RichEditor::make('answer.ar')
                ->label('Answer (Arabic)')
                ->required()
                ->columnSpanFull(),

            // Answer in English
            Forms\Components\RichEditor::make('answer.en')
                ->label('Answer (English)')
                ->required()
                ->columnSpanFull(),

            // Active toggle
            Forms\Components\Toggle::make('status')
                ->default(true),

    Forms\Components\Select::make('type')
    ->label('Type')
    ->options([
        'faqs' => 'FAQS',
        'privacy_policy' => 'Privacy Policy',
        'terms_and_conditions' => 'Terms and Conditions',
    ])
    ->default('faq') // Optional — set default selected value
    ->required()     // Optional — make field required
    ->native(false),


            // Sort order
            Forms\Components\TextInput::make('ord')
                ->numeric()
                ->default(0),





        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('question')
                ->label('Question')
                ->formatStateUsing(fn ($state, $record) => $record->question[app()->getLocale()] ?? '')
                ->searchable()
                ->limit(50),

            Tables\Columns\TextColumn::make('answer')
                ->label('Answer')
                ->formatStateUsing(fn ($state, $record) => strip_tags($record->answer[app()->getLocale()] ?? ''))
                ->limit(100)
                ->html(),

            Tables\Columns\TextColumn::make('type')
                ->label('type'),

            Tables\Columns\IconColumn::make('status')
                ->boolean(),

            Tables\Columns\TextColumn::make('ord')
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListFaqs::route('/'),
            //'create' => Pages\CreateFaq::route('/create'),
          //  'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
