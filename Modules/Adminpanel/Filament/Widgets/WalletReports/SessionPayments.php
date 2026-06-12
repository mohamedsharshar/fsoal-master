<?php

namespace Modules\Adminpanel\Filament\Widgets\WalletReports;

use App\Models\Transaction;
use App\Models\UserBalance;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SessionPayments extends ChartWidget
{
    public ?string $filter = 'daily';
    public array $charts = [];

    public function getType(): string
    {
        return 'line';
    }

    public function getData(): array
    {

        $transactions = Transaction::query()
            ->where('status', Transaction::STATUS_COMPLETED)
            ->orderBy('created_at', 'asc');

        switch ($this->filter) {

            case 'daily':
                $time = today()->subWeek()->startOfWeek();
                $this->charts['session_payments']['data'] = [];
                $this->charts['labels'] = [];
                for ($i = 0; $i < 7; $i ++){
                    $this->charts['session_payments']['data'][] = $transactions->where('type', Transaction::TYPE_TEACHER_PAYMENT)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addDays($i))->sum('amount');
                    $this->charts['topups']['data'][] = $transactions->where('type', Transaction::TYPE_PAYOUT)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addDays($i))->sum('amount');
                    $this->charts['refunds']['data'][] = $transactions->where('type', Transaction::TYPE_REFUND)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addDays($i))->sum('amount');
                }
                $this->charts['labels'] = [__('ms_lang.Sunday'), __('ms_lang.Monday'), __('ms_lang.Tuesday'),
                                        __('ms_lang.Wednesday'), __('ms_lang.Thursday'), __('ms_lang.Friday'),
                                        __('ms_lang.Saturday')
                                    ];
                break;
                
            case 'weekly':
                $time = today()->subMonth()->startOfMonth();
                $this->charts['session_payments']['data'] = [];
                $this->charts['labels'] = [];
                for ($i = 0; $i < 4; $i ++){
                    $this->charts['session_payments']['data'][] = $transactions->where('type', Transaction::TYPE_TEACHER_PAYMENT)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addWeeks($i))->sum('amount');
                    $this->charts['topups']['data'][] = $transactions->where('type', Transaction::TYPE_PAYOUT)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addWeeks($i))->sum('amount');
                    $this->charts['refunds']['data'][] = $transactions->where('type', Transaction::TYPE_REFUND)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addWeeks($i))->sum('amount');
                    $this->charts['labels'][] = $i + 1;
                }
                break;

            case 'monthly':
                $time = today()->startOfYear();
                $this->charts['session_payments']['data'] = [];
                $this->charts['labels'] = [];
                for ($i = 0; $i < 12; $i ++){
                    $this->charts['session_payments']['data'][] = $transactions->where('type', Transaction::TYPE_TEACHER_PAYMENT)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addMonths($i))->sum('amount');
                    $this->charts['topups']['data'][] = $transactions->where('type', Transaction::TYPE_WALLET_TOPUP)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addMonths($i))->sum('amount');
                    $this->charts['refunds']['data'][] = $transactions->where('type', Transaction::TYPE_REFUND)->whereDate('created_at', '>', $time)->whereDate('created_at', '<=', $time->addMonths($i))->sum('amount');
                }
                $this->charts['labels'] = [
                    __('ms_lang.Jan'),
                    __('ms_lang.Feb'),
                    __('ms_lang.Mar'),
                    __('ms_lang.Apr'),
                    __('ms_lang.May'),
                    __('ms_lang.Jun'),
                    __('ms_lang.Jul'),
                    __('ms_lang.Aug'),
                    __('ms_lang.Sep'),
                    __('ms_lang.Oct'),
                    __('ms_lang.Nov'),
                    __('ms_lang.Dec'),
                ];
                break;
        }

        return [
            'datasets' => [
                [
                    'label' => __('ms_lang.session_payments'),
                    'data' => $this->charts['session_payments']['data'],
                    'backgroundColor' => '#00ff00',
                    'borderColor' => '#00ff00',
                    'color' => '#00ff00',
                ],
                [
                    'label' => __('ms_lang.topups'),
                    'data' => $this->charts['topups']['data'],
                    'backgroundColor' => '#0000ff',
                    'borderColor' => '#0000ff',
                    'color' => '#0000ff',
                ],
                [
                    'label' => __('ms_lang.refunds'),
                    'data' => $this->charts['refunds']['data'],
                    'backgroundColor' => '#ff0000',
                    'borderColor' => '#ff0000',
                    'color' => '#ff0000',
                ],
            ],
            'labels' => $this->charts['labels'],
        ];
    }

    public function getColumnSpan(): int|string|array
    {
        return 'full'; // options: 1, 2, 3, 4, 6, 12, 'full'
    }

    protected function getFilters(): ?array
    {
        return [
            'daily' => __('ms_lang.daily'),
            'weekly' => __('ms_lang.weekly'),
            'monthly' => __('ms_lang.monthly'),
        ];
    }
}
