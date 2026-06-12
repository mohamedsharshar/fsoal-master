<?php

namespace App\Filament\Exports;

use App\Models\Seniority;
use App\Models\SenioritySubject;
use App\Models\Subject;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Facades\App;

class SenioritySubjectExporter extends Exporter
{
    protected static ?string $model = Subject::class;

    public static function getColumns(): array
    {
        $seniorities = Seniority::active()->orderBy('order')->get();
        $loopIteration = 1;
        $columns[] = ExportColumn::make('id')
            ->label('ID');
        $columns[] = ExportColumn::make('name')
            ->label(__('ms_lang.subject'));
        foreach ($seniorities as $id => $seniority) {
            $columns[] = ExportColumn::make("subject$loopIteration")
                ->label(fn() => $seniority->display_name[App::getLocale()])
                ->state(
                    fn($record) => $record->seniority_subjects
                        ->where('seniority_id', $seniority->id)
                        ->first()?->price
                );
            $loopIteration++;
        }
        return [
            ...$columns
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your seniority subject export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
