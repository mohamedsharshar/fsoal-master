<?php

namespace Modules\Teacher\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerformanceChartWidget extends ChartWidget
{
    protected static ?string $heading = 'الأداء الشهري';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $teacherId = Auth::id();
        $days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'];

        $completedData = [];
        $totalData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $completed = DB::table('bookings')
                ->where('teacher_id', $teacherId)
                ->whereDate('booking_date', $date)
                ->where('status', 'completed')
                ->count();

            $total = DB::table('bookings')
                ->where('teacher_id', $teacherId)
                ->whereDate('booking_date', $date)
                ->count();

            $completedData[] = $completed;
            $totalData[] = $total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'الحصص الإجمالية',
                    'data' => $totalData,
                    'borderColor' => 'rgb(147, 51, 234)',
                    'backgroundColor' => 'rgba(147, 51, 234, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'الحصص المكتملة',
                    'data' => $completedData,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $days,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                    'align' => 'end',
                    'rtl' => true,
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 20,
                    ],
                ],
                'tooltip' => [
                    'mode' => 'index',
                    'intersect' => false,
                    'rtl' => true,
                    'bodyAlign' => 'right',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(0, 0, 0, 0.05)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'interaction' => [
                'mode' => 'nearest',
                'axis' => 'x',
                'intersect' => false,
            ],
        ];
    }
}
