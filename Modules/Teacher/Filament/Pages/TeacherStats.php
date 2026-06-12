<?php

namespace Modules\Teacher\Filament\Pages;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Pages\Page;
use Filament\Support\Enums\IconPosition;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Parent\Filament\Widgets\StatsOverviewWidget;
use Modules\Teacher\Filament\Widgets\PerformanceChartWidget;
use Illuminate\Support\Facades\Response;

class TeacherStats extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'modules.teacher.filament.pages.teacher-stats';

    protected static bool $shouldRegisterNavigation = true;

    // public static function getNavigationGroup(): string
    // {
    //     return __('ms_lang.profile');
    // }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.info_panel');
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // StatsOverviewWidget::class,
            // PerformanceChartWidget::class,
        ];
    }

    public function getHeading(): string
    {
        return '';
    }

    protected function getViewData(): array
    {
        $teacher = Auth::user();

        $totalStudents = $this->getTotalStudents($teacher->id);
        $activeStudents = $this->getActiveStudents($teacher->id);
        $newStudentsThisMonth = $this->getNewStudentsThisMonth($teacher->id);

        // إحصائيات الجلسات (من enrollments)
        $totalSessions = $this->getTotalSessions($teacher->id);
        $completedSessions = $this->getCompletedSessions($teacher->id);
        $upcomingSessions = $this->getUpcomingSessions($teacher->id);
        $sessionsThisMonth = $this->getSessionsThisMonth($teacher->id);

        // إحصائيات الأرباح
        $totalEarnings = $this->getTotalEarnings($teacher->id);
        $monthlyEarnings = $this->getMonthlyEarnings($teacher->id);
        $pendingPayments = $this->getPendingPayments($teacher->id);

        // إحصائيات التقييمات
        $averageRating = $this->getAverageRating($teacher->id);
        $totalReviews = $this->getTotalReviews($teacher->id);

        // إحصائيات الحجوزات
        $totalBookings = $this->getTotalEnrollments($teacher->id);
        $pendingBookings = $this->getPendingEnrollments($teacher->id);
        $cancelledBookings = $this->getCancelledEnrollments($teacher->id);

        // إحصائيات الشهر الحالي
        $currentMonthStats = $this->getCurrentMonthStats($teacher->id);

        // إحصائيات الأسبوع الحالي
        $currentWeekStats = $this->getCurrentWeekStats($teacher->id);

        // إحصائيات الأداء اليومي للرسم البياني
        $performanceData = $this->getPerformanceChartData($teacher->id);

        // الجلسات القادمة
        $upcomingSessionsList = $this->getUpcomingSessionsList($teacher->id);

        $attendancePercentageChange = $this->getAttendancePercentageChange($teacher->id);
        $dailySessionsPercentageChange = $this->getDailySessionsPercentageChange($teacher->id);
        $privateSessionsPercentageChange = $this->getPrivateSessionsPercentageChange($teacher->id);
        $monthlyEarningsPercentageChange = $this->getMonthlyEarningsPercentageChange($teacher->id);
        $availableEarningsPercentageChange = $this->getAvailableEarningsPercentageChange($teacher->id);
        $totalStudentsPercentageChange = $this->getTotalStudentsPercentageChange($teacher->id);

        return [
            'teacher' => $teacher,
            'totalStudents' => $totalStudents,
            'activeStudents' => $activeStudents,
            'newStudentsThisMonth' => $newStudentsThisMonth,
            'totalSessions' => $totalSessions,
            'completedSessions' => $completedSessions,
            'upcomingSessions' => $upcomingSessions,
            'sessionsThisMonth' => $sessionsThisMonth,
            'totalEarnings' => $totalEarnings,
            'monthlyEarnings' => $monthlyEarnings,
            'pendingPayments' => $pendingPayments,
            'averageRating' => $averageRating,
            'totalReviews' => $totalReviews,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'cancelledBookings' => $cancelledBookings,
            'currentMonthStats' => $currentMonthStats,
            'currentWeekStats' => $currentWeekStats,
            'performanceData' => $performanceData,
            'upcomingSessionsList' => $upcomingSessionsList,
            'attendancePercentageChange' => $attendancePercentageChange,
            'dailySessionsPercentageChange' => $dailySessionsPercentageChange,
            'privateSessionsPercentageChange' => $privateSessionsPercentageChange,
            'monthlyEarningsPercentageChange' => $monthlyEarningsPercentageChange,
            'availableEarningsPercentageChange' => $availableEarningsPercentageChange,
            'totalStudentsPercentageChange' => $totalStudentsPercentageChange,
        ];
    }

    private function calculatePercentageChange($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return (($current - $previous) / $previous) * 100;
    }

    private function getAttendancePercentageChange($teacherId): float
    {
        $currentWeekStart = now()->startOfWeek();
        $currentWeekEnd = now()->endOfWeek();
        $lastWeekStart = now()->subWeek()->startOfWeek();
        $lastWeekEnd = now()->subWeek()->endOfWeek();

        // Get completed enrollments for current week
        $currentWeekCompleted = DB::table('enrollments')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->whereBetween('teacher_groups.start_date', [$currentWeekStart, $currentWeekEnd])
            ->where('enrollments.status', 'confirmed')
            ->count();

        $currentWeekTotal = DB::table('enrollments')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->whereBetween('teacher_groups.start_date', [$currentWeekStart, $currentWeekEnd])
            ->count();

        $currentWeekRate = $currentWeekTotal > 0 ? ($currentWeekCompleted / $currentWeekTotal) * 100 : 0;

        $lastWeekCompleted = DB::table('enrollments')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->whereBetween('teacher_groups.start_date', [$lastWeekStart, $lastWeekEnd])
            ->where('enrollments.status', 'confirmed')
            ->count();

        $lastWeekTotal = DB::table('enrollments')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->whereBetween('teacher_groups.start_date', [$lastWeekStart, $lastWeekEnd])
            ->count();

        $lastWeekRate = $lastWeekTotal > 0 ? ($lastWeekCompleted / $lastWeekTotal) * 100 : 0;

        return $this->calculatePercentageChange($currentWeekRate, $lastWeekRate);
    }

    private function getDailySessionsPercentageChange($teacherId): float
    {
        $today = now()->today();
        $yesterday = now()->subDay()->today();

        $todaySessions = DB::table('enrollments')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->whereDate('teacher_groups.start_date', $today)
            ->count();

        $yesterdaySessions = DB::table('enrollments')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->whereDate('teacher_groups.start_date', $yesterday)
            ->count();

        return $this->calculatePercentageChange($todaySessions, $yesterdaySessions);
    }

    private function getPrivateSessionsPercentageChange($teacherId): float
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $lastMonth = now()->subMonth()->month;
        $lastMonthYear = now()->subMonth()->year;

        $currentMonthPrivate = DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->whereMonth('joined_at', $currentMonth)
            ->whereYear('joined_at', $currentYear)
            ->count();

        $lastMonthPrivate = DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->whereMonth('joined_at', $lastMonth)
            ->whereYear('joined_at', $lastMonthYear)
            ->count();

        return $this->calculatePercentageChange($currentMonthPrivate, $lastMonthPrivate);
    }

    private function getMonthlyEarningsPercentageChange($teacherId): float
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $lastMonth = now()->subMonth()->month;
        $lastMonthYear = now()->subMonth()->year;

        $currentMonthEarnings = DB::table('transactions')
            ->where('to_user_id', $teacherId)
            ->where('type', 8) // enrolled lesson type
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->sum('amount');

        $lastMonthEarnings = DB::table('transactions')
            ->where('to_user_id', $teacherId)
            ->where('type', 8)
            ->whereMonth('created_at', $lastMonth)
            ->whereYear('created_at', $lastMonthYear)
            ->sum('amount');

        return $this->calculatePercentageChange($currentMonthEarnings, $lastMonthEarnings);
    }

    private function getAvailableEarningsPercentageChange($teacherId): float
    {
        $currentPending = $this->getPendingPayments($teacherId);

        $lastMonthPending = DB::table('transactions')
            ->where('to_user_id', $teacherId)
            ->where('type', 8)
            ->where('status', 0)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('amount');

        return $this->calculatePercentageChange($currentPending, $lastMonthPending);
    }

    private function getTotalStudentsPercentageChange($teacherId): float
    {
        $currentTotal = $this->getTotalStudents($teacherId);

        $lastMonthTotal = DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->where('created_at', '<', now()->startOfMonth())
            ->distinct('student_id')
            ->count('student_id');

        return $this->calculatePercentageChange($currentTotal, $lastMonthTotal);
    }

    private function getTotalStudents($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->distinct('student_id')
            ->count('student_id');
    }

    private function getActiveStudents($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->where('status', 'confirmed')
            ->where('joined_at', '>=', now()->subDays(30))
            ->distinct('student_id')
            ->count('student_id');
    }

    private function getNewStudentsThisMonth($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->distinct('student_id')
            ->count('student_id');
    }

    private function getTotalSessions($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->count();
    }

    private function getCompletedSessions($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->where('status', 'confirmed')
            ->whereNotNull('confirmed_at')
            ->count();
    }

    private function getUpcomingSessions($teacherId)
    {
        return DB::table('enrollments')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->where('enrollments.status', 'confirmed')
            ->where('teacher_groups.start_date', '>=', now())
            ->count();
    }

    private function getSessionsThisMonth($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->whereMonth('joined_at', now()->month)
            ->whereYear('joined_at', now()->year)
            ->count();
    }

    private function getTotalEarnings($teacherId)
    {
        return DB::table('transactions')
            ->where('to_user_id', $teacherId)
            ->where('type', 8) // enrolled lesson type
            ->where('status', 1)
            ->sum('amount');
    }

    private function getMonthlyEarnings($teacherId)
    {
        return DB::table('transactions')
            ->where('to_user_id', $teacherId)
            ->where('type', 8)
            ->where('status', 1)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
    }

    private function getPendingPayments($teacherId)
    {
        return DB::table('transactions')
            ->where('to_user_id', $teacherId)
            ->where('type', 8)
            ->where('status', 0)
            ->sum('amount');
    }

    private function getAverageRating($teacherId)
    {
        return 4.5; // You can implement actual rating logic here
    }

    private function getTotalReviews($teacherId)
    {
        return 20; // You can implement actual review count here
    }

    private function getTotalEnrollments($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->count();
    }

    private function getPendingEnrollments($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->where('status', 'pending')
            ->count();
    }

    private function getCancelledEnrollments($teacherId)
    {
        return DB::table('enrollments')
            ->where('teacher_id', $teacherId)
            ->where('status', 'cancelled')
            ->count();
    }

    private function getCurrentMonthStats($teacherId)
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        return [
            'sessions' => DB::table('enrollments')
                ->where('teacher_id', $teacherId)
                ->whereBetween('joined_at', [$startOfMonth, $endOfMonth])
                ->count(),
            'earnings' => DB::table('transactions')
                ->where('to_user_id', $teacherId)
                ->where('type', 8)
                ->where('status', 1)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->sum('amount'),
            'new_students' => DB::table('enrollments')
                ->where('teacher_id', $teacherId)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->distinct('student_id')
                ->count('student_id'),
        ];
    }

    private function getCurrentWeekStats($teacherId)
    {
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        return [
            'sessions' => DB::table('enrollments')
                ->where('teacher_id', $teacherId)
                ->whereBetween('joined_at', [$startOfWeek, $endOfWeek])
                ->count(),
            'earnings' => DB::table('transactions')
                ->where('to_user_id', $teacherId)
                ->where('type', 8)
                ->where('status', 1)
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->sum('amount'),
        ];
    }

    private function getPerformanceChartData($teacherId)
    {
        $days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $completedCount = DB::table('enrollments')
                ->where('teacher_id', $teacherId)
                ->whereDate('joined_at', $date)
                ->where('status', 'confirmed')
                ->whereNotNull('confirmed_at')
                ->count();

            $totalCount = DB::table('enrollments')
                ->where('teacher_id', $teacherId)
                ->whereDate('joined_at', $date)
                ->count();

            $data[] = [
                'day' => $days[$date->dayOfWeek],
                'completed' => $completedCount,
                'total' => $totalCount,
            ];
        }

        return $data;
    }

    private function getUpcomingSessionsList($teacherId)
    {
        return DB::table('enrollments')
            ->join('users', 'enrollments.student_id', '=', 'users.id')
            ->join('teacher_groups', 'enrollments.group_id', '=', 'teacher_groups.id')
            ->where('enrollments.teacher_id', $teacherId)
            ->where('enrollments.status', 'confirmed')
            ->where('teacher_groups.start_date', '>=', now())
            ->orderBy('teacher_groups.start_date')
            ->select(
                'enrollments.*',
                'users.name as student_name',
                'users.img as student_avatar',
                'teacher_groups.start_date as booking_date',
                'teacher_groups.title as group_title'
            )
            ->limit(10)
            ->get();
    }
}
