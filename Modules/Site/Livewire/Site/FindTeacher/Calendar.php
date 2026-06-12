<?php

namespace Modules\Site\Livewire\Site\FindTeacher;

use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Calendar extends Component
{
    public $selectedDate, $btn, $teacherId, $selectedTimeId;
    public $selectedTime;
    public $currentMonth;
    public $currentYear;
    public $availableTimes = [], $getRemainingAvailableSlots = [];
    public $availableDates = [];

    public function mount($teacherId, $btn)
    {

        $this->btn = $btn;
        $this->teacherId = $teacherId;
        $this->selectedDate = Carbon::now()->toDateString();
        $this->currentMonth = Carbon::now()->month;
        $this->currentYear = Carbon::now()->year;

        $this->availableTimes  = $this->getAvailableTimes();
        $this->availableDates = $this->getAvailableDates();
        $this->getRemainingAvailableSlots = $this->getRemainingAvailableSlots();
        //dd($this->getRemainingAvailableSlots,$this->availableTimes,$this->availableDates);
        //dd($this->getAvailableDates());
        //dd($this->getAvailableTimes());
        //dd($this->getRemainingAvailableSlots());


    }

    public function previousMonth()
    {
        if ($this->currentMonth == 1) {
            $this->currentMonth = 12;
            $this->currentYear--;
        } else {
            $this->currentMonth--;
        }

        $this->availableDates = $this->getAvailableDates();
    }

    public function nextMonth()
    {
        if ($this->currentMonth == 12) {
            $this->currentMonth = 1;
            $this->currentYear++;
        } else {
            $this->currentMonth++;
        }
        $this->availableDates = $this->getAvailableDates();
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
        $this->selectedTime = null;

        $this->availableTimes  = $this->getAvailableTimes();
        $this->getRemainingAvailableSlots = $this->getRemainingAvailableSlots();
    }

    public function selectTime($time, $id = 0)
    {
        $this->selectedTime = $time;
        $this->selectedTimeId = $id;

        //$this->modalbookLesson();
        $this->dispatch('clearClassNotes');
        // $this->dispatch('timeSelected', time: $time, id: $id);
    }




    public function render()
    {
        return view('site::livewire.site.find-teacher.calendar', [
            'weeks' => $this->getCalendarDays(),
            'monthName' => Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->format('F Y'),
            'availableTimes' => $this->getAvailableTimes(),
            'getRemainingAvailableSlots' => $this->getRemainingAvailableSlots()
        ]);
    }







    public function getRemainingAvailableSlots()
    {
        if (!$this->selectedDate || !$this->teacherId) return [];

        $selectedDateCarbon = Carbon::parse($this->selectedDate);

        // Get booked classes for the day
        $bookedClasses = TeacherGroup::where('teacher_id', $this->teacherId)
            ->where('status', 'published')
            ->whereDate('class_start_time', $this->selectedDate)
            ->get(['class_start_time', 'class_duration']);

        $availabilities = TeacherAvailability::where(
            'teacher_id',
            $this->teacherId
        )
            ->where('is_active', 1)
            ->where('date', $this->selectedDate)
            // ->whereDate('starts_at', '<=', $this->selectedDate)
            // ->whereDate('ends_at', '>=', $this->selectedDate)
            ->get();

        $availableSlots = collect();
        foreach ($availabilities as $slot) {
            // $start = Carbon::parse($slot->starts_at)->copy()->setDateFrom($selectedDateCarbon);
            // $end = Carbon::parse($slot->ends_at)->copy()->setDateFrom($selectedDateCarbon);
            $slotDate = Carbon::parse($slot->date)->format('Y-m-d');
            $start = Carbon::parse("{$slotDate} {$slot->from_time}");
            $end   = Carbon::parse("{$slotDate} {$slot->to_time}");
            if ($end->lessThanOrEqualTo($start)) continue;

            while ($start < $end) {
                if (
                    $start->format('H:i') < '12:00' ||
                    ($slotDate == now()->format('Y-m-d') &&
                        $start->format('H:i') < now()->format('H:i'))
                ) {
                    $start->addMinutes(60); // step size
                    continue;
                }

                $slotStart = $start->copy();
                $slotEnd = $start->copy()->addMinutes(60); // slot duration, change as needed

                $overlap = $bookedClasses->first(function ($class) use ($slotStart, $slotEnd) {
                    $classStart = Carbon::parse($class->class_start_time);
                    $classEnd = $classStart->copy()->addMinutes($class->class_duration ?? 60);
                    return $slotStart->lt($classEnd) && $slotEnd->gt($classStart);
                });

                if (!$overlap) {
                    $availableSlots->push([
                        'id' => null,
                        'time' => $slotStart->format('H:i'),
                    ]);
                }

                $start->addMinutes(60);
            }
        }

        return $availableSlots
            ->unique('time')
            ->sortBy('time')
            ->values()
            ->toArray();
    }

    public function getAvailableDates()
    {
        if (!$this->teacherId) return [];

        return TeacherAvailability::where('teacher_id', $this->teacherId)
            ->where('is_active', 1)
            ->whereBetween('date', [
                Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->startOfMonth(),
                Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->endOfMonth()
            ])
            ->get()
            ->map(function ($availability) {
                $dates = [];
                // $start = Carbon::parse($availability->starts_at);
                // $end = Carbon::parse($availability->ends_at);
                $slotDate = Carbon::parse($availability->date)->format('Y-m-d');
                $start = Carbon::parse("{$slotDate} {$availability->from_time}");
                $end   = Carbon::parse("{$slotDate} {$availability->to_time}");
                while ($start->lte($end)) {
                    $dates[] = $start->format('Y-m-d');
                    $start->addDay();
                }
                return $dates;
            })
            ->flatten()
            ->unique()
            ->values()
            ->toArray();
    }

    public function getAvailableTimes()
    {
        if (!$this->selectedDate || !$this->teacherId) return [];

        return TeacherGroup::where('teacher_id', $this->teacherId)
            ->where('status', 'published')
            ->whereDate('class_start_time', $this->selectedDate)
            //->pluck('class_start_time')
            // ->map(function($datetime) {
            //     return Carbon::parse($datetime)->format('H:i');
            // })
            ->get(['id', 'class_start_time'])
            ->map(function ($row) {
                return [
                    'id' => $row->id,
                    'time' => Carbon::parse($row->class_start_time)->format('H:i'),
                ];
            })
            ->unique('time')
            ->values()
            ->toArray();
    }

    public function getCalendarDays()
    {
        $firstDay = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $lastDay = $firstDay->copy()->endOfMonth();
        $startDate = $firstDay->copy()->startOfWeek();
        $endDate = $lastDay->copy()->endOfWeek();
        $availableDates = $this->getAvailableDates();

        $days = [];
        $current = $startDate->copy();
        // dd($current->isToday() );

        while ($current->lte($endDate)) {
            $days[] = [
                'date' => $current->format('Y-m-d'),
                'day' => $current->day,
                'isCurrentMonth' => $current->month == $this->currentMonth,
                'isToday' => $current->isToday(),
                'isPast' => $current->isPast() && !$current->isToday(),
                'isAvailable' => in_array($current->format('Y-m-d'), $availableDates),
            ];
            $current->addDay();
        }

        return collect($days)->chunk(7);
    }


    /************************************************************************************* */

    public function modalbookLesson()
    {

        if (!$this->selectedTime && !$this->selectedTimeId) {
            $this->dispatch('unauth', message: 'Please select a time to book a lesson.');
            return;
        }


        if (Auth::check()) {
            if (!in_array(auth()->user()->role_id, [4, 5])) {
                $this->dispatch('unauth', message: 'Only students & parents can book lesson.');
                return;
            }
        } else {
            $this->dispatch('unauth', message: 'Please login to book a lesson.');
            return;
        }
        $this->dispatch('open_new_order_modal');
        $this->dispatch('new_order', date: $this->selectedDate, time: $this->selectedTime, id: $this->selectedTimeId);
    }
}
