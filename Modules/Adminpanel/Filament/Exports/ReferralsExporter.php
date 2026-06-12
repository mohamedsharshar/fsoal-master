<?php

namespace Modules\Adminpanel\Filament\Exports;

use App\Models\Referrals;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ReferralsExporter extends Exporter
{
    protected static ?string $model = Referrals::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('referrer.name')
                ->label(__('ms_lang.referrer')),
            ExportColumn::make('referred.name')
                ->label(__('ms_lang.referred_user')),
            ExportColumn::make('status')
                ->label(__('ms_lang.status')),
            ExportColumn::make('reward_status')
                ->label(__('ms_lang.reward_status')),
            ExportColumn::make('created_at')
                ->label(__('ms_lang.created_at')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your referrals export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
