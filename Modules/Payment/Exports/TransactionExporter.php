<?php

namespace Modules\Payment\Exports;

use App\Models\Transaction;
use Filament\Actions\Concerns\CanExportRecords;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class TransactionExporter extends Exporter
{

    protected static ?string $model = Transaction::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('user.name'),
            ExportColumn::make('user.type'),
            ExportColumn::make('type'),
            ExportColumn::make('payment_method'),
            ExportColumn::make('description'),
            ExportColumn::make('lesson.name'),
            ExportColumn::make('amount'),
            ExportColumn::make('new_balance'),
            ExportColumn::make('from_user_id'),
            ExportColumn::make('created_at'),
            ExportColumn::make('new_bal+ance'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your transaction export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
