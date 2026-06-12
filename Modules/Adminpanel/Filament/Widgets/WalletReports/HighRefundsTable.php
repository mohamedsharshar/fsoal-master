<?php

namespace Modules\Adminpanel\Filament\Widgets\WalletReports;

use App\Models\Transaction;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;

class HighRefundsTable extends BaseWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::query()
                                ->orderBy('amount', 'asc')
                                ->where('type', Transaction::TYPE_REFUND)
                                ->where('status', Transaction::STATUS_COMPLETED)
                                ->with(['user', 'reciever'])
            )
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('ms_lang.sender'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('reciever.name')
                    ->label(__('ms_lang.receiver'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('total_amount')
                    ->label(__('ms_lang.total_amount'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->sortable()
                    ->dateTime(),
            ])
            ->emptyStateHeading(__('ms_lang.no_data'));
    }

    protected function getTableHeading(): string | Htmlable | null
    {
        return __('ms_lang.top_teacher_earning');
    }

    public function getColumnSpan(): int|string|array
    {
        return 'full'; // options: 1, 2, 3, 4, 6, 12, 'full'
    }
}   
