<?php

namespace Modules\Teacher\Filament\Widgets;

use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\Teacher\Filament\Resources\ClassPackageResource;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource;
use Saade\FilamentFullCalendar\Actions\CreateAction;
use Saade\FilamentFullCalendar\Actions\DeleteAction;
use Saade\FilamentFullCalendar\Actions\EditAction;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;

class CalendarWidget extends FullCalendarWidget
{
    public Model|string|null $model = TeacherAvailability::class;

    private function getArabicTitle($title): string
    {
        if (is_string($title)) {
            $decoded = json_decode($title, true);
            if (is_array($decoded) && isset($decoded['ar'])) {
                return $decoded['ar'];
            }
        }

        if (is_array($title) && isset($title['ar'])) {
            return $title['ar'];
        }

        return is_string($title) ? $title : '';
    }

    private function getEventColor($status): array
    {
        if ($status === 'canceled') {
            return [
                'color' => '#ef4444',
                'backgroundColor' => '#ef4444',
                'borderColor' => '#ef4444',
            ];
        }

        // default لـ published
        return [
            'color' => '#8b5cf6',
            'backgroundColor' => '#8b5cf6',
            'borderColor' => '#8b5cf6',
        ];
    }

    public function fetchEvents(array $fetchInfo): array
    {
        $allEvents = [];


        $start = \Carbon\Carbon::parse($fetchInfo['start'])->startOfDay();
        $end = \Carbon\Carbon::parse($fetchInfo['end'])->endOfDay();


        $availabilityEvents = TeacherAvailability::query()
            ->where('teacher_id', Auth::id())
            ->whereNotNull('date')
            ->whereNotNull('from_time')
            ->whereNotNull('to_time')
            ->where('date', '>=', $start->format('Y-m-d'))
            ->where('date', '<=', $end->format('Y-m-d'))
            ->get()
            ->map(function (TeacherAvailability $event) {
                $fromTime = is_string($event->from_time) ? $event->from_time : $event->from_time->format('H:i:s');
                $toTime = is_string($event->to_time) ? $event->to_time : $event->to_time->format('H:i:s');

                return [
                    'id' => $event->id,
                    'start' => $event->date->format('Y-m-d') . 'T' . $fromTime,
                    'end'   => $event->date->format('Y-m-d') . 'T' . $toTime,
                    'color' => '#3b82f6',
                    'backgroundColor' => '#35c95a',
                    'borderColor' => '#35c95a',
                    'textColor' => '#ffffff',
                    'allDay' => false,
                ];
            });

        $allEvents = array_merge($allEvents, $availabilityEvents->toArray());


        $teacherGroups = TeacherGroup::query()
            ->where('teacher_id', Auth::id())
            ->whereIn('type', ['package', 'class', 'private'])
            ->get();

        foreach ($teacherGroups as $group) {

            if ($group->type === 'package' && $group->schedule_days && $group->schedule_time) {
                $scheduleDays = json_decode($group->schedule_days, true) ?: [];
                $scheduleTime = $group->schedule_time;
                $startDate = \Carbon\Carbon::parse($group->start_date);
                $endDate = \Carbon\Carbon::parse($group->end_date);


                $currentDate = $startDate->copy();
                while ($currentDate->lte($endDate)) {
                    $dayName = strtolower($currentDate->format('D'));

                    if (in_array($dayName, $scheduleDays)) {
                        $eventStart = $currentDate->format('Y-m-d') . 'T' . $scheduleTime;
                        $eventEnd = $currentDate->copy()->addMinutes($group->duration_minutes);

                        $title = $group->type == 'package' ? 'دورة' : 'حصة جماعية';

                        $eventColor = $this->getEventColor($group->status);

                        $allEvents[] = [
                            'id' => 'group_package_' . $group->id . '_' . $currentDate->format('Y-m-d'),
                            'title' => $title,
                            'start' => $eventStart,
                            'name' => $this->getArabicTitle($group->title),
                            'subject' => $group->subject?->name,
                            'grade_level' => $group->gradeLevel?->name,
                            'language' => $group->language,
                            'duration_minutes' => $group->duration_minutes,
                            'max_students' => $group->max_students,
                            'enrollments_count' => $group->enrollments()->count(),
                            'end' => $eventEnd->format('Y-m-d\TH:i:s'),
                            ...$eventColor,
                            'textColor' => '#ffffff',
                            'allDay' => false,
                        ];
                    }

                    $currentDate->addDay();
                }
            }


            if ($group->type === 'class' && $group->class_start_time) {
                $eventStart = \Carbon\Carbon::parse($group->class_start_time);
                $eventEnd = $eventStart->copy()->addMinutes($group->duration_minutes);

                if ($eventStart->gte($start) && $eventStart->lte($end)) {
                    $title = $group->type == 'class' ? 'حصة جماعية' : 'حصة خاصة';


                    $eventColor = $this->getEventColor($group->status);

                    $allEvents[] = [
                        'id' => 'group_class_' . $group->id,
                        'title' => $title,
                        'name' => $this->getArabicTitle($group->title),
                        'subject' => $group->subject?->name,
                        'grade_level' => $group->gradeLevel?->name,
                        'language' => $group->language,
                        'duration_minutes' => $group->duration_minutes,
                        'max_students' => $group->max_students,
                        'enrollments_count' => $group->enrollments()->count(),
                        'start' => $eventStart->format('Y-m-d\TH:i:s'),
                        'end' => $eventEnd->format('Y-m-d\TH:i:s'),
                        ...$eventColor,
                        'textColor' => '#ffffff',
                        'allDay' => false,
                    ];
                }
            }


            if ($group->type === 'private' && $group->class_start_time) {
                $eventStart = \Carbon\Carbon::parse($group->class_start_time);
                $eventEnd = $eventStart->copy()->addMinutes($group->duration_minutes);

                if ($eventStart->gte($start) && $eventStart->lte($end)) {
                    $title = $group->type == 'private' ?   'حصة خاصة' : 'دورة خاصة';


                    $eventColor = $this->getEventColor($group->status);

                    $allEvents[] = [
                        'id' => 'group_private_' . $group->id,
                        'title' => $title,
                        'name' => $this->getArabicTitle($group->title),
                        'subject' => $group->subject?->name,
                        'grade_level' => $group->gradeLevel?->name,
                        'language' => $group->language,
                        'duration_minutes' => $group->duration_minutes,
                        'max_students' => $group->max_students,
                        'enrollments_count' => $group->enrollments()->count(),
                        'start' => $eventStart->format('Y-m-d\TH:i:s'),
                        'end' => $eventEnd->format('Y-m-d\TH:i:s'),
                        ...$eventColor,
                        'textColor' => '#ffffff',
                        'allDay' => false,
                    ];
                }
            }
        }

        return $allEvents;
    }

    public function config(): array
    {
        return [
            'initialView' => 'timeGridWeek',
            'firstDay' => 6,
            'slotDuration' => '00:30:00',
            'slotLabelInterval' => '00:30:00',
            'contentHeight' => 1000, // ارتفاع ثابت
            'expandRows' => true,
            'slotLabelFormat' => [
                'hour' => 'numeric',
                'minute' => '2-digit',
                'omitZeroMinute' => false,
                'meridiem' => 'short'
            ],
            'allDaySlot' => false,
            'selectable' => true,
            'editable' => true,
            'eventOverlap' => false,
            'displayEventTime' => false,
            'displayEventEnd' => false,
            'slotMinTime' => '12:00:00',
            'slotMaxTime' => '23:00:00',
            'headerToolbar' => [
                'left' => 'prev,title,next',
                'center' => '',
                'right' => 'customCurrentTime',
            ],
            'businessHours' => [
                'daysOfWeek' => [0, 1, 2, 3, 4, 5, 6],
                'startTime' => '12:00',
                'endTime' => '23:00',
            ],
            'customButtons' => [
                'customCurrentTime' => [
                    'text' => $this->getCurrentTime(),
                    'click' => $this->getCurrentTimeScript(),
                ],
            ],
        ];
    }


    public function getStyles(): string
    {
        return <<<CSS
        .fc-timegrid-slot {
            height: 70px !important;
        }
        .fc-timegrid-axis-frame {
            height: 70px !important;
        }
        .fc-timegrid-event {
            min-height: 70px !important;
            font-size: 14px !important;
        }
        .fc-timegrid-col {
            min-width: 150px !important;
        }
        .fc-timegrid-slot-label-frame {
            font-size: 14px !important;
            padding: 8px !important;
        }
    CSS;
    }

    private function getCurrentTime(): string
    {
        return now()->format('h:i A');
    }

    private function getCurrentTimeScript(): string
    {
        return <<<JS
            function() {
                console.log('الوقت الحالي:', '{$this->getCurrentTime()}');
            }
        JS;
    }

    public function getFormSchema(): array
    {
        return [
            Grid::make()
                ->columns(1)
                ->schema([
                    DatePicker::make('date')
                        ->label('التاريخ')
                        ->required()
                        ->afterOrEqual('today')
                        ->native(false)
                        ->displayFormat('d/m/Y'),

                    Grid::make()
                        ->columns(2)
                        ->schema([
                            Select::make('from_time')
                                ->label('من الساعة')
                                ->required()
                                ->options($this->getTimeOptions())
                                ->native(false),

                            Select::make('to_time')
                                ->label('إلى الساعة')
                                ->required()
                                ->options($this->getTimeOptions())
                                ->native(false),
                        ]),

                    Checkbox::make('weekly_repeat')
                        ->label('تكرار أسبوعي')
                        ->default(false)
                        ->helperText('تكرار هذا اليوم لمدة 3 أشهر'),
                ]),
        ];
    }

    protected function getTimeOptions(): array
    {
        $times = [];
        $start = \Carbon\Carbon::createFromTime(12, 0);
        $end = \Carbon\Carbon::createFromTime(23, 0);

        while ($start <= $end) {
            $timeString = $start->format('H:i');
            $displayTime = $start->format('g:i A');
            $times[$timeString] = $displayTime;
            $start->addMinutes(30);
        }

        return $times;
    }

    protected function modalActions(): array
    {
        return [
            CreateAction::make()
                ->mountUsing(
                    function (Form $form, array $arguments) {
                        $start = \Carbon\Carbon::parse($arguments['start'] ?? now());
                        $end = \Carbon\Carbon::parse($arguments['end'] ?? now()->addHour());

                        $form->fill([
                            'date' => $start->format('Y-m-d'),
                            'from_time' => $this->roundToNearestHalfHour($start),
                            'to_time' => $this->roundToNearestHalfHour($end),
                            'weekly_repeat' => false,
                        ]);
                    }
                )
                ->using(function (array $data): Model {
                    $weeklyRepeat = $data['weekly_repeat'] ?? false;
                    unset($data['weekly_repeat']);

                    $data['teacher_id'] = Auth::id();

                    // إنشاء السجل الأول
                    $record = TeacherAvailability::create($data);

                    // إذا تم تفعيل التكرار الأسبوعي
                    if ($weeklyRepeat) {
                        $this->createWeeklyRepeats($record);
                    }

                    return $record;
                }),

            EditAction::make()
                ->mountUsing(
                    function (TeacherAvailability $record, Form $form, array $arguments) {
                        $form->fill([
                            'date' => $record->date->format('Y-m-d'),
                            'from_time' => $record->from_time,
                            'to_time' => $record->to_time,
                        ]);
                    }
                ),

            DeleteAction::make(),
        ];
    }

    protected function headerActions(): array
    {
        return [];
    }

    private function roundToNearestHalfHour(\Carbon\Carbon $time): string
    {
        $minutes = $time->minute;
        $roundedMinutes = round($minutes / 30) * 30;

        if ($roundedMinutes == 60) {
            $time->addHour();
            $roundedMinutes = 0;
        }

        return $time->setMinutes($roundedMinutes)->format('H:i');
    }

    private function createWeeklyRepeats(TeacherAvailability $record): void
    {
        $teacherId = Auth::id();
        $dayOfWeek = $record->date->dayOfWeek;
        $startDate = $record->date->copy()->addWeek(); // البدء من الأسبوع القادم
        $endDate = $startDate->copy()->addMonths(3);
        $totalCreated = 0;

        $currentDate = $startDate->copy();

        // البحث عن نفس يوم الأسبوع القادم
        while ($currentDate->dayOfWeek != $dayOfWeek && $currentDate->lte($endDate)) {
            $currentDate->addDay();
        }

        // تكرار أسبوعي لمدة 3 أشهر
        while ($currentDate->lte($endDate)) {
            // التحقق من عدم وجود سجل مكرر
            $exists = TeacherAvailability::where('teacher_id', $teacherId)
                ->where('date', $currentDate->format('Y-m-d'))
                ->where('from_time', $record->from_time)
                ->where('to_time', $record->to_time)
                ->exists();

            if (!$exists) {
                TeacherAvailability::create([
                    'teacher_id' => $teacherId,
                    'date' => $currentDate->format('Y-m-d'),
                    'from_time' => $record->from_time,
                    'to_time' => $record->to_time,
                ]);
                $totalCreated++;
            }

            $currentDate->addWeek();
        }

        if ($totalCreated > 0) {
            \Filament\Notifications\Notification::make()
                ->title("تم إنشاء {$totalCreated} فترة توفر جديدة لمدة 3 أشهر")
                ->success()
                ->send();
        }
    }

    private function getTeacherGroupsBaseUrl(): string
    {
        // الحصول على URL الأساسي لصفحة تعديل TeacherGroup
        // استخدام معرف مؤقت ثم استبداله بـ placeholder
        $dummyUrl = ClassPackageResource::getUrl('details', ['record' => 1]);
        // استبدال معرف مؤقت بـ placeholder
        return preg_replace('/\d+\/edit$/', ':id/details', $dummyUrl);
    }

    public function viewDidMount(): string
    {
        return <<<JS
            function({ view }) {
               
                setTimeout(() => {    const toolbarContainer = document.querySelector('.fc-toolbar-chunk > div');
                    if (toolbarContainer) {
                        toolbarContainer.classList.add('teacher-calendar-toolbar-container');
                    }
                    
                    
                }, 100);
            }
        JS;
    }






    public function eventDidMount(): string
    {
        return <<<JS
            function({ event, el, view }) {
            
                if (!event.id.startsWith('group_')) {
                    const deleteBtn = document.createElement('button');
                    deleteBtn.innerHTML = '×';
                    deleteBtn.style.cssText = `
                        position: absolute;
                        top: 2px;
                        left: 4px;
                        background: rgba(255,255,255,0.3);
                        border: none;
                        color: white;
                        font-size: 14px;
                        cursor: pointer;
                        width: 18px;
                        height: 18px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        line-height: 1;
                    `;
                    
                    deleteBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        el.click();
                    });
                    
                    el.appendChild(deleteBtn);
                }
    
           
                el.addEventListener('mouseenter', function(e) {
                    if (String(event.id).startsWith('group_')) {
                        el.style.cursor = 'pointer';
                    }
                });
    
                el.addEventListener('click', function(e) {
                    if (!String(event.id).startsWith('group_')) return;
                    e.stopPropagation();
                    const title = event.title || '-';
                    const name = event.extendedProps?.name || event.name || '-';
                    const subject = event.extendedProps?.subject || event.subject || '-';
                    const grade_level = event.extendedProps?.grade_level || event.grade_level || '-';
                    const language = event.extendedProps?.language || event.language || '-';
                    const duration_minutes = event.extendedProps?.duration_minutes || event.duration_minutes || '-';
                    const max_students = event.extendedProps?.max_students || event.max_students || '-';
                    const enrollments_count = event.extendedProps?.enrollments_count || event.enrollments_count || '-';
                    const start = new Date(event.start).toLocaleString('ar-EG', { hour: '2-digit', minute: '2-digit', hour12: true, weekday: 'long' });
                    const statusColor = event.backgroundColor || '#8b5cf6';
                    const isCanceled = statusColor === '#ef4444';
                    
                    // حفظ معرف الحدث للاستخدام في الزر
                    const eventIdData = String(event.id);
    
                    Swal.fire({
                        html: `
                            <div style="direction: rtl; text-align: right; font-family: 'Tajawal', sans-serif;">
                                <div style="background: #fff; border-radius: 16px; padding: 16px; border: 1px solid #eee;">
                                    
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                    <span style="font-weight: 600; font-size: 15px;">\${title}</span>   
                                    <span style="font-size: 14px; color: \${isCanceled ? '#ef4444' : '#6b7280'};">
                                            \${isCanceled ? 'ملغاة' : 'نشطة'}
                                        </span>
                                    </div>

                                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                                        <span style="background: #e0e7ff; color: #1e40af; padding: 6px 10px; border-radius: 8px; font-size: 13px;">
                                             \${name}
                                        </span>
                                        <span style="background: #e0e7ff; color: #1e40af; padding: 6px 10px; border-radius: 8px; font-size: 13px;">
                                            \${start}
                                        </span>
                                    </div>
    
                                    <div style="margin-top: 16px; text-align: center;">
                                        <button id="more-info-btn" style="
                                            background: none;
                                            color: #8b5cf6;
                                            border: 1px solid #8b5cf6;
                                            padding: 8px 16px;
                                            border-radius: 12px;
                                            font-size: 14px;
                                            font-weight: 500;
                                            cursor: pointer;
                                        ">
                                            المزيد من المعلومات
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `,
                        showConfirmButton: false,
                        background: 'transparent',
                        width: '380px',
                    });
    
                    setTimeout(() => {
                        const btn = document.getElementById('more-info-btn');
                        if (btn) {
                            btn.addEventListener('click', () => {
                                // استخراج معرف المجموعة من event.id
                                const eventId = eventIdData;
                                let groupId = null;
                                
                                if (eventId.startsWith('group_package_')) {
                                    // group_package_{id}_{date}
                                    const parts = eventId.split('_');
                                    groupId = parts[2];
                                } else if (eventId.startsWith('group_class_')) {
                                    // group_class_{id}
                                    const parts = eventId.split('_');
                                    groupId = parts[2];
                                } else if (eventId.startsWith('group_private_')) {
                                    // group_private_{id}
                                    const parts = eventId.split('_');
                                    groupId = parts[2];
                                }
                                
                                if (groupId) {
                                    // إغلاق النافذة الحالية والانتقال إلى صفحة المجموعة
                                    Swal.close();
                                    
                                    // استخدام URL من PHP (يتم حقنه من خلال baseUrl)
                                    const baseUrl = '{$this->getTeacherGroupsBaseUrl()}';
                                    const targetUrl = baseUrl.replace(':id', groupId);
                                    window.location.href = targetUrl;
                                } else {
                                    Swal.fire({
                                        title: 'خطأ',
                                        text: 'لا يمكن العثور على معرف المجموعة',
                                        icon: 'error',
                                        confirmButtonText: 'إغلاق',
                                        confirmButtonColor: '#8b5cf6'
                                    });
                                }
                            });
                        }
                    }, 300);
                });
    
                // ✅ تحديث الوقت كل دقيقة في الزر المخصص
                setInterval(function() {
                    const now = new Date();
                    const timeString = now.toLocaleTimeString('ar-SA', { 
                        hour: '2-digit', 
                        minute: '2-digit',
                        hour12: true 
                    });
                    
                    const currentTimeBtn = document.querySelector('.fc-customCurrentTime-button');
                    if (currentTimeBtn) {
                        currentTimeBtn.textContent = timeString;
                    }
                }, 60000);
            }
        JS;
    }
}
