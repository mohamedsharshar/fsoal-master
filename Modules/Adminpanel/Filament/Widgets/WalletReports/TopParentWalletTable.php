<?php

namespace Modules\Adminpanel\Filament\Widgets\WalletReports;

use App\Models\Transaction;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;

class TopParentWalletTable extends BaseWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::query()->select('from_user_id', DB::raw('SUM(amount) as total_amount'))
                    ->where('transactions.type', Transaction::TYPE_TEACHER_PAYMENT)
                    ->where('transactions.status', Transaction::STATUS_COMPLETED)
                    ->groupBy('from_user_id')
                    ->join('users', 'from_user_id', '=', 'users.id')
                    ->orderBy('total_amount', 'desc')
                    ->take(10)
                    ->with('user')
            )
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('ms_lang.name')),
                TextColumn::make('total_amount')
                    ->label(__('ms_lang.total_amount')),
            ])
            ->emptyStateHeading(__('ms_lang.no_data'))
            ->paginated(false);
    }

    protected function getTableHeading(): string | Htmlable | null
    {
        return __('ms_lang.top_parent_wallet_usage');
    }
}   
