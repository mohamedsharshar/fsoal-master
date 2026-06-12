<?php

namespace Modules\Teacher\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $teacherId = Auth::id();

        // Calculate attendance percentage
        $totalSessions = DB::table('bookings')
            ->where('teacher_id', $teacherId)
            ->count();

        $completedSessions = DB::table('bookings')
            ->where('teacher_id', $teacherId)
            ->where('status', 'completed')
            ->count();

        $attendancePercentage = $totalSessions > 0
            ? round(($completedSessions / $totalSessions) * 100)
            : 0;

        // Today's sessions
        $todaySessions = DB::table('bookings')
            ->where('teacher_id', $teacherId)
            ->whereDate('booking_date', today())
            ->count();

        // Private sessions today
        $privateSessions = DB::table('bookings')
            ->where('teacher_id', $teacherId)
            ->whereDate('booking_date', today())
            ->where('session_type', 'private')
            ->count();

        return [
            Stat::make('نسبة الحضور الأسبوعي', $attendancePercentage)
                ->description('مقارنة بالأسبوع الماضي')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->extraAttributes([
                    'class' => 'stat-card',
                ]),

            Stat::make('عدد الجلسات اليوم', $todaySessions)
                ->description('جلسات اليوم')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary')
                ->chart([3, 5, 10, 8, 15, 12, 17]),

            Stat::make('صافي الحصص خصوصية اليوم', $privateSessions)
                ->description('جلسات خاص')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger')
                ->chart([17, 16, 14, 15, 14, 13, 12]),
        ];
    }

    protected function getColumns(): int
    {
        return 3;
    }
}
