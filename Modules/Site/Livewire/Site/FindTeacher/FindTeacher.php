<?php

namespace Modules\Site\Livewire\Site\FindTeacher;

use App\Models\CountryCity;
use App\Models\Curriculum;
use App\Models\Subject;
use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use App\Models\TeacherSubjectPrice;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserFavorite;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Site\Http\Services\SubjectService;
use Modules\Site\Http\Services\TeacherService;
use Modules\Site\Http\Services\StageService;
use App\Services\TelrPaymentService;
use Livewire\Attributes\On;

class FindTeacher extends Component
{
    use WithPagination;
    public $subjects = [], $stages = [], $countries = [], $curriculms = [];

    public $subjectFilter = [], $stageFilter = [], $curriculumFilter = [], $langFilter = [];
    public $ratingFilter = '', $search = '', $per_page = 10;
    // ///////////////////////////////////////////////////////////////////////
    public $btn, $teacherId, $selectedTimeId;
    public $currentMonth;
    public $currentYear;
    public $availableDates = [];
    public $availableTimes = [], $getRemainingAvailableSlots = [];

    public $selectedTime, $class_id, $class, $bookprice, $booksubject, $booksubjectId,
        $teacherSubjects, $selectedDate;

    public $booksubject_id, $telrteacherId, $selectedDates = [], $selectedTimes = [];

    public $children = [], $child_id, $parent_id;

    public $telrteacher_id, $experiences = [], $prices = [], $subject_price, $teacher;
    public  $priceMin = 1;
    public $priceMax = 200;
    public $priceStep = 1;

    public $currentMonthx = [],$alltimes=[];
    public $currentYearx = [], $classperiod = 60, $newprice = 0, $xcheck = false, $class_notes = '';

    ////////////////////////////////////////////////////////////////////////




    public function updatedXcheck($value)
    {
        if ($value) {
            $this->newprice = $this->bookprice / 2 ?? '0';
            $this->classperiod = 30;
        } else {
            $this->newprice = $this->bookprice ?? '0';
            $this->classperiod = 60;
        }
    }




    #[On('priceUpdated')]
    public function updatePrice($data)
    {
        if ($data['field'] === 'priceMin') {
            $this->priceMin = $data['value'];
        }

        if ($data['field'] === 'priceMax') {
            $this->priceMax = $data['value'];
        }
    }
    public function mount(
        SubjectService $subjectService,
        TeacherService $teacherService,
        StageService $stageService,
    ) {

        // dd(now()->format('Y-m-d H:i:s'));
        $this->subjects = $subjectService->getActiveSubjects();
        //  $this->teachers = $teacherService->getActiveFilterTeachers();
        $this->stages = $stageService->getActiveStages();
        $this->countries = CountryCity::where('is_active', 1)->get();
        $this->curriculms = Curriculum::where('status', 1)->get();
        //  dd($this->countries);
        ///////////////////////////////calender/////////////////////////////
        $this->btn = false;

        $this->selectedDate = Carbon::now()->toDateString();
        $this->currentMonth = Carbon::now()->month;
        $this->currentYear = Carbon::now()->year;

        // $this->availableTimes  = $this->getAvailableTimes();
        // $this->availableDates = $this->getAvailableDates();

    }

    public function render()
    {


        $teachers = User::where('role_id', 3)
            ->where('status', 'active')
            ->where('deleted_at', null)
            ->with('favoriteTeachers', 'favoritedByStudents', 'subjectPricing')
            ->where(function ($query) {
                $query->whereHas('subjectPricing', function ($q) {
                    $q->whereBetween('hourly_rate', [$this->priceMin, $this->priceMax]);
                });
            });

        if (!empty($this->search)) {
            $teachers->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('name_en', 'like', '%' . $this->search . '%')
                    ->orWhere('lname', 'like', '%' . $this->search . '%')
                    ->orWhere('lname_en', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->subjectFilter)) {
            $teachers->whereHas('curriculumSubjects', function ($q) {
                $q->whereIn('subject_id', $this->subjectFilter);
            });
        }

        if (!empty($this->stageFilter)) {
            $teachers->whereHas('curriculumSubjects', function ($q) {
                $q->whereIn('stage_id', $this->stageFilter);
            });
        }

        if (!empty($this->curriculumFilter)) {
            $teachers->whereHas('curriculumSubjects', function ($q) {
                $q->whereIn('curriculum_id', $this->curriculumFilter);
            });
        }

        if (!empty($this->langFilter)) {
            $teachers->whereHas('curriculumSubjects', function ($q) {
                $q->whereIn('lang_id', $this->langFilter);
            });
        }

        if (!empty($this->ratingFilter)) {
            $teachers->whereHas('receivedRates', function ($q) {
                $q->select('tutor_id')
                    ->groupBy('tutor_id')
                    ->havingRaw('ROUND(AVG(rate), 0) = ?', [$this->ratingFilter]);
            });
        }

        $teachers = $teachers->paginate($this->per_page);

        //dd($teachers);

        return view('site::livewire.site.find-teacher.find-teacher', [
            'monthName' => Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->format('F Y'),
            'teachers' => $teachers,
        ])
            ->layout('site::livewire.site.layouts.app');
    }




    public function getTeachers()
    {

        $teachers = User::where('role_id', 3)
            ->where('is_active', 'Y')
            ->paginate(5);

        return $teachers;
    }


    public function getTeacherPrice($teacher_id)
    {
        $data = TeacherSubjectPrice::where('teacher_id', $teacher_id)->get();
        if (count($data) > 0) {
            $data = $data[0];
            if ($data->duration_60_enabled != null) {
                return $data->duration_60_enabled . ' /hr';
            } elseif ($data->duration_45_enabled != null) {
                return $data->duration_45_enabled . ' /45 m';
            } elseif ($data->duration_30_enabled != null) {
                return $data->duration_30_enabled . ' /30 m';
            } else {
                return '0.00';
            }
        } else {
            return '0.00';
        }
    }








    /////////////////////////////////////calender/////////////////

    public function previousMonth($teacherId)
    {
        // if ($this->currentMonth == 1) {
        //     $this->currentMonth = 12;
        //     $this->currentYear--;
        // } else {
        //     $this->currentMonth--;
        // }

        if (!isset($this->currentMonthx[$teacherId])) {
            $this->currentMonthx[$teacherId] = $this->currentMonth;
            $this->currentYearx[$teacherId] = $this->currentYear;
        }

        if ($this->currentMonthx[$teacherId] == 1) {
            $this->currentMonthx[$teacherId] = 12;
            $this->currentYearx[$teacherId]--;
        } else {
            $this->currentMonthx[$teacherId]--;
        }
    }

    public function nextMonth($teacherId)
    {
        // if ($this->currentMonth == 12) {
        //     $this->currentMonth = 1;
        //     $this->currentYear++;
        // } else {
        //     $this->currentMonth++;
        // }

        if (!isset($this->currentMonthx[$teacherId])) {
            $this->currentMonthx[$teacherId] = $this->currentMonth;
            $this->currentYearx[$teacherId] = $this->currentYear;
        }

        if ($this->currentMonthx[$teacherId] == 12) {
            $this->currentMonthx[$teacherId] = 1;
            $this->currentYearx[$teacherId]++;
        } else {
            $this->currentMonthx[$teacherId]++;
        }
    }

    public function selectDate($date, $teacherId)
    {

        // dd($date,$teacherId);
                //dd($this->selectedDates[$teacherId]);

        $this->selectedDate = $date;
        $this->selectedTime = null;
        if(isset($this->selectedTimes[$teacherId])){
           unset($this->selectedTimes[$teacherId]);
        }

        //dd($this->selectedDates);

        $this->availableTimes  = $this->getAvailableTimes($teacherId);

        $this->telrteacherId = $teacherId;
        $this->selectedDates[$teacherId] = $date;
        // $this->getRemainingAvailableSlots($teacherId);

    }

    public function selectTime($time, $teacherId)
    {

        //$this->selectedTimes[$teacherId] = null;

        $this->selectedTime = $time;
        $this->selectedTimeId = $teacherId ?? 0;
        $this->telrteacherId = $teacherId ?? 0;

        $this->selectedTimes[$teacherId] = $time;
        $this->class_notes = '';
        // $this->dispatch('timeSelected', time: $time, id: $id);

        $this->modalbookLesson($teacherId);
    }
    public function bookLesson()
    {

        if (!$this->selectedTime || !$this->selectedTimeId) {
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
        $this->dispatch('new_order', time: $this->selectedTime, id: $this->selectedTimeId);
    }







    public function addToMyFavourite($teacherId)
    {


        //  dd($teacherId);
        if (!Auth::check()) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Please login to add to favorite.',
                'icon' => 'error'
            ]);
            return;
        }
        if (!in_array(auth()->user()->role_id, [4, 5])) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Only students & parents can add to favorite.',
                'icon' => 'error'
            ]);
            return;
        }

        if (!$teacherId) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Invalid teacher.',
                'icon' => 'error'
            ]);
            return;
        }
        if ($teacherId == auth()->user()->id) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'You cannot add yourself to favorites.',
                'icon' => 'error'
            ]);
            return;
        }

        $existing = UserFavorite::where('favoriter_id', auth()->user()->id)
            ->where('favorited_id', $teacherId)
            ->first();
        if ($existing) {

            $existing->delete();
            $this->dispatch('addtofavourite', [
                'title' => 'remove from favourits',
                'text' => 'Teacher has been removed from your favorites.',
                'icon' => 'error'
            ]);
        } else {

            UserFavorite::create([
                'favoriter_id' => auth()->user()->id,
                'favorited_id' => $teacherId,
            ]);


            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Teacher has been added to your favorites.',
                'icon' => 'success'
            ]);
        }

        // auth()->user()->favorites()->create([
        //     'favorited_id' => $teacherId,
        // ]);


    }



    /************************************************************************************* */



    public function getRemainingAvailableSlots($teacher_id)
    {
        if (!$this->selectedDate || !$teacher_id) return [];

        $selectedDateCarbon = Carbon::parse($this->selectedDate);

        // Get booked classes for the day
        $bookedClasses = TeacherGroup::where('teacher_id', $teacher_id)
            ->where('status', 'published')
            ->whereDate('class_start_time', $this->selectedDates[$teacher_id]?? now()->format('Y-m-d'))
            ->get(['class_start_time', 'class_duration']);

        $availabilities = TeacherAvailability::where(
            'teacher_id',
            $teacher_id
        )
            ->where('is_active', 1)
            ->where('date', $this->selectedDates[$teacher_id]?? now()->format('Y-m-d'))
            // ->whereDate('starts_at', '<=', $this->selectedDates[$teacher_id])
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
                        $start->format('H:i') <= now()->format('H:i'))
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
                        'id' => $teacher_id,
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

    public function getAvailableDates($teacherId)
    {
        if (!$teacherId) return [];

        $currentMonth = $this->currentMonthx[$teacherId] ?? $this->currentMonth;
        $currentYear = $this->currentYearx[$teacherId] ?? $this->currentYear;
        return TeacherAvailability::where('teacher_id', $teacherId)
            ->where('is_active', 1)
            ->whereBetween('date', [
                Carbon::createFromDate($currentYear, $currentMonth, 1)->startOfMonth(),
                Carbon::createFromDate($currentYear, $currentMonth, 1)->endOfMonth()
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

    public function getAvailableTimes($teacherId)
    {
        if (!$this->selectedDate || !$teacherId) return [];

        return TeacherGroup::where('teacher_id', $teacherId)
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

    public function getCalendarDays($teacherId)
    {


        $currentMonth = $this->currentMonthx[$teacherId] ?? $this->currentMonth;
        $currentYear = $this->currentYearx[$teacherId] ?? $this->currentYear;
        $firstDay = Carbon::createFromDate($currentYear, $currentMonth, 1);
        $lastDay = $firstDay->copy()->endOfMonth();
        $startDate = $firstDay->copy()->startOfWeek();
        $endDate = $lastDay->copy()->endOfWeek();

        $availableDates = $this->getAvailableDates($teacherId);

        $days = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $days[] = [
                'date' => $current->format('Y-m-d'),
                'day' => $current->day,
                'isCurrentMonth' => $current->month == $currentMonth,
                'isToday' => $current->isToday(),
                'isPast' => $current->isPast() && !$current->isToday(),
                'isAvailable' => in_array($current->format('Y-m-d'), $availableDates),
            ];
            $current->addDay();
        }

        return collect($days)->chunk(7);
    }



    /******************************************************************************************** */





    public function modalbookLesson($teacherId)
    {



        if ($this->selectedTimeId != $teacherId) {
            $this->dispatch('unauth', message: 'Please select a time to book a lesson.');
            return;
        }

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

        $this->getTeacherData($teacherId);
        $this->dispatch('open_new_order_modal-find-teacher');
        $this->dispatch('new_order', date: $this->selectedDate, time: $this->selectedTime, id: $this->selectedTimeId);
    }


    public function getTeacherData($id)
    {
        if ($id) {
            $this->telrteacher_id = $id;

            $this->teacher = User::find($this->telrteacher_id);
            $this->getExperiences();
            $this->prices = $this->getTeacherSubject();
            $this->teacherSubjects = $this->getTeacherSubjectsprice($this->telrteacher_id);

            if (!$this->teacher) {
                return redirect()->route('home');
            }
        } else {
            return redirect()->route('home');
        }
    }

    public function getExperiences()
    {
        $experiences = UserDocument::where('user_id', $this->telrteacher_id)
            ->get();
        //dd($experiences);
        if (count($experiences) > 0) {
            $this->experiences = $experiences;
        } else {
            $this->experiences = [];
        }
    }


    public function getTeacherSubject()
    {
        $prices = TeacherSubjectPrice::with('subject')->where('teacher_id', $this->telrteacher_id)->get();
        if (count($prices) > 0) {
            $this->subject_price = $prices[0];
            return $prices;
        } else {
            return [];
        }
    }
    public function getSubjectPrice($subject_id)
    {
        $subject_price = TeacherSubjectPrice::where('teacher_id', $this->telrteacher_id)
            ->where('subject_id', $subject_id)
            ->first();
        if ($subject_price) {
            $this->subject_price = $subject_price;
        }
    }


    public function getTeacherSubjectsprice($teacher_id)
    {
        $tescherSubjectsPrice = TeacherSubjectPrice::where('teacher_id', $teacher_id)->get();
        $this->teacherSubjects = $tescherSubjectsPrice;
    }

    public function updatedBooksubjectId($value)
    {
        $this->getTeacherSubjectPrice($value);
    }
    public function getTeacherSubjectPrice($subject_id)
    {

        $subject_price = TeacherSubjectPrice::where('teacher_id', $this->telrteacher_id)
            ->where('subject_id', $subject_id)
            ->first();
        //dd($subject_price);
        if ($subject_price) {
            $this->bookprice = $subject_price->hourly_rate;
            $this->booksubject = Subject::find($subject_id);
            $this->newprice = $subject_price->hourly_rate;
            $this->xcheck = false;
        }
    }


    public function getTeacherPricemax_min($teacher_id)
    {
        $prices = TeacherSubjectPrice::where('teacher_id', $teacher_id)
            ->get();
        if (count($prices) > 0) {
            $max = $prices->max('hourly_rate');
            $min = $prices->min('hourly_rate');

            if ($max === $min) {
                return $max;
            }

            return $min . ' - ' . $max;
        } else {
            return '0.00';
        }
    }

    /***************************************************************************************** */




    /********************************************************************* */
    public function startBookSeat()
    {


        if (!Auth::check()) {
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'Please login to book a lesson.',
                'icon' => 'error'
            ]);
            return;
        }
        if (!in_array(auth()->user()->role_id, [4, 5])) {
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'Only students can book a lesson .',
                'icon' => 'error'
            ]);
            return;
        }







        if (auth()->user()->role_id == 5) {
            $this->parent_id = auth()->user()->id;
            $children = User::where('parent_id', auth()->user()->id)->get();
            if ($children->count() > 0) {
                $this->children = $children;
                $this->child_id = $children[0]->id ?? null;

                $this->dispatch('select_child', [
                    'children' => $children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'img' => $child->img,
                        ];
                    })->toArray()
                ]);

                return;
            } else {

                $this->dispatch('paycheck', [
                    'title' => 'payment check',
                    'text' => 'You have no children to enroll them in this class.',
                    'icon' => 'error'
                ]);
                return;
            }
        }


        //if student
        $this->bookSeat(new TelrPaymentService());
    }



    public function bookSeatForChild($child_id)
    {

        if (!$child_id) {
            $this->child_id = null;
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'Please select child to enroll them in this class.',
                'icon' => 'error'
            ]);
            return;
        }
        $this->child_id = $child_id;

        //    $enrolledusers = Enrollment::where('group_id', $this->class->id)->pluck('student_id')->toArray();

        //     if (in_array($child_id, $enrolledusers)) {
        //         $this->dispatch('paycheck', [
        //             'title' => 'payment check',
        //             'text' => 'This child is already enrolled in this class.',
        //             'icon' => 'error'
        //         ]);
        //         return;
        //     }


        $this->bookSeat(new TelrPaymentService());
    }


    public function bookSeat($telr)
    {
        /*******************check user wallet *************************** */

        // dd($telr);
        $student_id = $this->child_id ?? Auth::id();
        $teacher_id = $this->telrteacher_id;
        $selectedTime = $this->selectedTime;
        $selectedDate = $this->selectedDate ?? null;
        $subject_id = $this->booksubject_id ?? null;
        $amount = $this->newprice ?? 0;

        // dd($student_id, $teacher_id, $selectedTime, $selectedDate, $subject_id, $amount,$this->telrteacher_id);
        
        $paymentFormWallet = $telr->checkWallet([
            'amount' => $amount ?? 0,
            'currency' => 'SAR',
            'description' => 'Book a private lesson' ?? '',
            'lesson_id' => null,
            'type' => Transaction::TYPE_BOOK_PRIVATE_LESSON,
            'from_user_id' => Auth::id(),
            'to_user_id' => $teacher_id,
            'payment_method' => 'wallet',
            'student_id' => $student_id ?? null,
            'lesson_time' => $selectedTime ?? null,
            'lesson_date' => $selectedDate ?? null,
            'subject_id' => $subject_id ?? null,
            'duration' => $this->classperiod ?? 60,
            'class_notes' => $this->class_notes ?? null,
        ]);

        //if true
        if ($paymentFormWallet == 'OK') {
            $this->dispatch('booked_from_wallet', [
                'title' => 'Booked From Wallet',
                'text' => 'You have enough balance in your wallet to book this class.',
                'icon' => 'success'
            ]);

            return;
        }

        /************************telrpayment*********************** */
        $payment = $telr->createPayment([
            'cart_id' => 'cart_' . time() . '_' . $teacher_id,
            'amount' => $amount ?? 0,
            'currency' => 'SAR',
            'description' => 'Book a private lesson' ?? '',
            'lesson_id' => null,
            'type' => Transaction::TYPE_BOOK_PRIVATE_LESSON,
            'from_user_id' => Auth::id(),
            'to_user_id' => $teacher_id,
            'payment_method' => 'telr',
            'student_id' => $student_id ?? null,
            'lesson_time' => $selectedTime ?? null,
            'lesson_date' => $selectedDate ?? null,
            'subject_id' => $subject_id ?? null,
            'duration' => $this->classperiod ?? 60,
            'class_notes' => $this->class_notes ?? null,

        ]);

        //dd($payment);
        if ($payment['success']) {
            return redirect($payment['url']);
        }
    }
}
