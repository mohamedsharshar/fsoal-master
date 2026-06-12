<?php

namespace Modules\Community\Filament\Resources;

use Modules\Community\Filament\Resources\ContentResource\Pages;
use Modules\Community\Filament\Resources\ContentResource\RelationManagers;
use App\Models\Content;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContentResource extends Resource
{
    protected static ?string $model = Content::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    public static function getNavigationGroup(): string
    {
        return __('ms_lang.content_management');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->options([
                        1 => 'Article',
                        2 => 'Video',
                        3 => 'Image',
                        4 => 'Audio',
                    ])
                    ->nullable(),
                Forms\Components\TextInput::make('title')
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('content_data')
                    ->columnSpanFull(),
                Forms\Components\Select::make('creator_id')
                    ->relationship('creator', 'name')
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options([
                        Content::STATUS_PENDING => __('ms_lang.Pending'),
                        Content::STATUS_UNDER_REVIEW => __('ms_lang.Under_Review'),
                        Content::STATUS_APPROVED => __('ms_lang.Approved'),
                        Content::STATUS_REJECTED => __('ms_lang.Rejected'),
                    ])
                    ->default(Content::STATUS_PENDING),
                Forms\Components\Select::make('admin_id')
                    ->relationship('admin', 'name')
                    ->nullable(),
                Forms\Components\Select::make('admin_status')
                    ->options([
                        1 => 'Approved',
                        2 => 'Rejected',
                        3 => 'Pending',
                    ])
                    ->nullable(),
                Forms\Components\Textarea::make('admin_notes')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->date(),

                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.title'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label(__('ms_lang.type'))
                    ->formatStateUsing(fn (Content $record) => $record->type_name)
                    ->sortable(),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label(__('ms_lang.creator'))
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('ms_lang.status'))
                    ->formatStateUsing(fn (Content $record) => $record->status_name)
                    ->badge()
                    ->color(fn (Content $record): string => match ($record->status) {
                        Content::STATUS_PENDING => 'gray',
                        Content::STATUS_UNDER_REVIEW => 'warning',
                        Content::STATUS_APPROVED => 'success',
                        Content::STATUS_REJECTED => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('aiReports.reason')
                    ->label(__('ms_lang.ai_reports'))
                    ->searchable(),
            ])
            ->actions([
               // Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('review')
                    ->label(__('ms_lang.review'))
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn (Content $record): string => static::getUrl('review', ['record' => $record->id]))
                    ->openUrlInNewTab(),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label(__('ms_lang.type'))
                    ->options([
                        Content::TYPE_QUIZ => __('ms_lang.Quiz'),
                        Content::TYPE_POST => __('ms_lang.Post'),
                    ]),

                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.status'))
                    ->options([
                        Content::STATUS_PENDING => __('ms_lang.Pending'),
                        Content::STATUS_UNDER_REVIEW => __('ms_lang.Under_Review'),
                        Content::STATUS_APPROVED => __('ms_lang.Approved'),
                        Content::STATUS_REJECTED => __('ms_lang.Rejected'),
                    ]),


            ]);
    }
    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContents::route('/'),
            'review' => Pages\ReviewContent::route('/{record}/review'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }


    // LOCALIZATION =====================================================================
    // LOCALIZATION =====================================================================
    // LOCALIZATION =====================================================================


    public static function getBreadCrumb(): string
    {
        return __('ms_lang.Content Moderation Queue');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.Content Moderation Queue');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.Content Moderation Queue');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.Content Moderation Queue');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Content Moderation Queue');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Content Moderation Queue');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadgeColor(): string | null
    {
        $count = Content::count();
        return $count > 0 ? 'success' : 'gray';
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title'];
    }


}
