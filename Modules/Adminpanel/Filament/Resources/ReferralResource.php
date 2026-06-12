<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Exports\ReferralsExporter;
use Modules\Adminpanel\Filament\Resources\ReferralResource\Pages;
use Modules\Adminpanel\Filament\Resources\ReferralResource\RelationManagers;
use App\Models\Referral;
use App\Models\Referrals;
use Filament\Actions\Exports\Models\Export;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Enums\FiltersLayout;

class ReferralResource extends Resource
{
    protected static ?string $model = Referrals::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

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
                // المرسل (Referrer)
                Tables\Columns\TextColumn::make('referrer.name')
                    ->label(__('ms_lang.referrer'))
                    ->sortable()
                    ->searchable(),

                // المستقبل (Referred User)
                Tables\Columns\TextColumn::make('referred.name')
                    ->label(__('ms_lang.referred_user'))
                    ->sortable()
                    ->searchable(),

                // كود الإحالة
                Tables\Columns\TextColumn::make('referral_code')
                    ->label(__('ms_lang.referral_code'))
                    ->copyable()
                    ->sortable()
                    ->searchable(),

                // حالة الإحالة
                Tables\Columns\BadgeColumn::make('status')
                    ->label(__('ms_lang.status'))
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger' => 'invalid',
                        'info'    => 'under_review',
                    ])
                    ->sortable(),

                // حالة المكافأة
                Tables\Columns\BadgeColumn::make('reward_status')
                    ->label(__('ms_lang.reward_status'))
                    ->colors([
                        'success'   => 'granted',
                        'danger'    => 'revoked',
                        'secondary' => 'expired',
                    ])
                    ->sortable(),

                // القناة (ويب / موبايل)
                Tables\Columns\TextColumn::make('source')
                    ->label(__('ms_lang.source'))
                    ->sortable(),

                // علامات الاحتيال
                Tables\Columns\IconColumn::make('fraud_flag')
                    ->label(__('ms_lang.fraud'))
                    ->boolean(),

                // سبب الاحتيال
                Tables\Columns\TextColumn::make('fraud_reason')
                    ->label(__('ms_lang.fraud_reason'))
                    ->limit(30),

                // التاريخ
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(ReferralsExporter::class),
            ])
            ->filters([
                // فلترة بالتاريخ
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label(__('ms_lang.from')),
                        Forms\Components\DatePicker::make('until')
                            ->label(__('ms_lang.to')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    })
                    ->columns(2)
                    ->columnSpan(2),

                // فلترة بالحالة
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.status'))
                    ->options([
                        'pending'      => __('ms_lang.pending'),
                        'completed'    => __('ms_lang.completed'),
                        'invalid'      => __('ms_lang.invalid'),
                        'under_review' => __('ms_lang.under_review'),
                    ]),

                // فلترة بحالة Fraud
                Tables\Filters\TernaryFilter::make('fraud_flag')
                    ->label(__('ms_lang.fraud')),

                // فلترة بالـ Referrer Email أو ID
              
            ], layout: FiltersLayout::AboveContent)
            ->actions([
                // Tables\Actions\ViewAction::make(),
                // Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListReferrals::route('/'),
            // 'create' => Pages\CreateReferral::route('/create'),
            // 'edit' => Pages\EditReferral::route('/{record}/edit'),
        ];
    }



    public static function getBreadCrumb(): string
    {
        return __('ms_lang.referrals');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.referrals');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.referrals');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.referrals');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.referrals');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.referrals');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.referrals_Management');
    }

    protected static ?int $navigationSort = 2;

    public static function getGloballySearchableAttributes(): array
    {
        return ['title'];
    }
}
