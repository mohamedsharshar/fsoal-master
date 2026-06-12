<?php

namespace Modules\Site\Livewire\Site\FindTeacher;

use Livewire\Component;
use Carbon\Carbon;

class Calendar extends Component
{
    public $selectedDate, $btn,$teacher_id;
    public $selectedTime;
    public $currentMonth;
    public $currentYear;
    public $availableTimes = ['09:30', '11:00', '14:30', '16:00', '18:30'];
    
    public function mount($teacherId,$btn)
    {
        $this->btn = $btn;
        $this->teacher_id = $teacherId;
        $this->currentMonth = Carbon::now()->month;
        $this->currentYear = Carbon::now()->year;
    }

    public function previousMonth()
    {
        if ($this->currentMonth == 1) {
            $this->currentMonth = 12;
            $this->currentYear--;
        } else {
            $this->currentMonth--;
        }
    }

    public function nextMonth()
    {
        if ($this->currentMonth == 12) {
            $this->currentMonth = 1;
            $this->currentYear++;
        } else {
            $this->currentMonth++;
        }
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
    }

    public function selectTime($time)
    {
        $this->selectedTime = $time;
    }

    public function getCalendarDays()
    {
        $firstDay = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $lastDay = $firstDay->copy()->endOfMonth();
        $startDate = $firstDay->copy()->startOfWeek();
        $endDate = $lastDay->copy()->endOfWeek();
        
        $days = [];
        $current = $startDate->copy();
        
        while ($current->lte($endDate)) {
            $days[] = [
                'date' => $current->format('Y-m-d'),
                'day' => $current->day,
                'isCurrentMonth' => $current->month == $this->currentMonth,
                'isToday' => $current->isToday(),
                'isPast' => $current->isPast() && !$current->isToday(),
            ];
            $current->addDay();
        }
        
        return collect($days)->chunk(7);
    }

    public function render()
    {
        return view('site::livewire.site.find-teacher.calendar', [
            'weeks' => $this->getCalendarDays(),
            'monthName' => Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->format('F Y')
        ]);
    }


    
}