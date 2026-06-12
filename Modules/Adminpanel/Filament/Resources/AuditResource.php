<?php

namespace Modules\Adminpanel\Filament\Resources;

use Filament\Tables\Enums\FiltersLayout;
use Modules\Adminpanel\Filament\Resources\AuditResource\Pages;
use Modules\Adminpanel\Filament\Resources\AuditResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use OwenIt\Auditing\Models\Audit;

class AuditResource extends Resource
{
    protected static ?string $model = Audit::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-magnifying-glass';
    protected static ?int $navigationSort = 7;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('ms_lang.user'))
                    ->searchable()
                    ->sortable()
                    ->default('N/A'),

                Tables\Columns\TextColumn::make('event')
                    ->label(__('ms_lang.event'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        'restored' => 'info',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('auditable_type')
                    ->label(__('ms_lang.model'))
                    ->formatStateUsing(fn ($state) => class_basename($state))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('auditable_id')
                    ->label(__('ms_lang.model_id'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('old_values_count')
                    ->label(__('ms_lang.old_values'))
                    ->getStateUsing(fn ($record) => count($record->old_values ?? [])),

                Tables\Columns\TextColumn::make('new_values_count')
                    ->label(__('ms_lang.new_values'))
                    ->getStateUsing(fn ($record) => count($record->new_values ?? [])),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label(__('ms_lang.ip_address'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.date'))
                    ->dateTime()
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('search')
                    ->form([
                        Forms\Components\TextInput::make('search')
                            ->label(__('ms_lang.search') . ' (' . __('ms_lang.user') . '/' . __('ms_lang.model') . '/' . __('ms_lang.event') . ')'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($search = $data['search'] ?? null) {
                            $query->where(function ($q) use ($search) {
                                $q->where('event', 'like', "%$search%")
                                    ->orWhere('auditable_type', 'like', "%$search%")
                                    ->orWhereHas('user', function ($userQuery) use ($search) {
                                        $userQuery->where('name', 'like', "%$search%")
                                                ->orWhere('email', 'like', "%$search%");
                                    })
                                    ->orWhere('ip_address', 'like', "%$search%");
                            });
                        }
                    })
                    ->columnSpan(2),

                Tables\Filters\SelectFilter::make('event')
                    ->label(__('ms_lang.event'))
                    ->options([
                        'created' => __('ms_lang.created'),
                        'updated' => __('ms_lang.updated'),
                        'deleted' => __('ms_lang.deleted'),
                        'restored' => __('ms_lang.restored'),
                    ])
                    ->columnSpan(1),

                Tables\Filters\Filter::make('created_at')
                    ->label(__('ms_lang.date_range'))
                    ->form([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('from')
                                    ->label(__('ms_lang.from_date')),
                                Forms\Components\DatePicker::make('to')
                                    ->label(__('ms_lang.to_date')),
                            ]),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['to'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->columnSpan(3),

                Tables\Filters\Filter::make('user_id')
                    ->form([
                        Forms\Components\Select::make('user_id')
                            ->label(__('ms_lang.user'))
                            ->options(fn() => \App\Models\User::pluck('name', 'id'))
                            ->searchable()
                            ->placeholder(__('ms_lang.select_user')),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($userId = $data['user_id'] ?? null) {
                            $query->where('user_id', $userId);
                        }
                    })
                    ->columnSpan(1),

                Tables\Filters\Filter::make('auditable_type')
                    ->form([
                        Forms\Components\Select::make('auditable_type')
                            ->label(__('ms_lang.model_type'))
                            ->options(fn() => Audit::distinct('auditable_type')->pluck('auditable_type', 'auditable_type'))
                            ->searchable()
                            ->placeholder(__('ms_lang.select_model_type')),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($auditableType = $data['auditable_type'] ?? null) {
                            $query->where('auditable_type', $auditableType);
                        }
                    })
                    ->columnSpan(1),

            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(6)
            ->filtersFormWidth('full')
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListAudits::route('/'),
            'view' => Pages\ViewAudit::route('/{record}'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['event', 'auditable_type', 'user.name', 'ip_address'];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Platform Settings');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.audits');
    }

    public static function getBreadcrumb(): string
    {
        return __('ms_lang.audits');
    }


}
