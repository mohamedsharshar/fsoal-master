<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\StageResource;
use App\Http\Resources\TeacherAvailabilityCollection;
use App\Http\Resources\TeacherGroupResource;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;
use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\User;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $role)
    {
        $role_id = match ($role) {
            'teacher' => User::TEACHER,
            'student' => User::STUDENT,
            'parent' => User::PARENT,
        };

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $userQuery = User::query();

        $with = [
            'langs',
        ];


        if ($role_id == User::TEACHER) {
            $userQuery->has('subjectPricing');
            $with[] = 'subjectPricing';
            $with[] = 'subjectPricing.subject';
        }

        $userQuery->with($with);

        $availablityQuery = TeacherAvailability::query();

        $where = [
            'status' => 'active',
            'role_id' => $role_id
        ];

        if ($request->search && $request->search != '') {
            $userQuery->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->time) {
            $time = explode(',', $request->time);


            $times = array_map(fn($v) => [
                'start' => parseDate(today()->format('Y-m-d') . ' ' . "{$v}:00")->format('H:i'),
                'end' => parseDate(today()->format('Y-m-d') . ' ' . "{$v}:00")->addHour()->format('H:i'),
            ], $time);

            foreach ($times as $interval) {
                $availablityQuery->orWhere(
                    fn($q) => $q->where('from_time', '<=', $interval['start'])
                        ->where('to_time', '>=', $interval['end'])
                );
            }
        }

        if ($request->days) {
            $days = explode(',', $request->days);
            $days = '("' . implode('","', $days) . '")';

            $availablityQuery->whereRaw("DAYOFWEEK(`date`) IN $days");
        }

        if ($request->subjects) {
            $subjectsIds = explode(',', $request->subjects);

            $userQuery->whereHas(
                'subjectPricing',
                fn($q) => $q
                    ->whereIn('subject_id', $subjectsIds)
            );
        }

        if ($request->price) {
            $price = explode(',', $request->price);

            $minPrice = $price[0];
            $maxPrice = $price[1];

            $userQuery->whereHas(
                'subjectPricing',
                fn($q) => $q
                    ->whereBetween('hourly_rate', [$minPrice, $maxPrice])
            );
        }

        if ($request->langs) {
            $langs = explode(',', $request->langs);

            $userQuery->whereHas(
                'langs',
                function ($q) use ($langs) {
                    $convertedLangs = [];
                    foreach ($langs as $lang) {
                        switch ($lang) {
                            case 'ar':
                                $convertedLangs[] = 'arabic';
                                $convertedLangs[] = 'العربية';
                                break;
                            case 'en':
                                $convertedLangs[] = 'english';
                                $convertedLangs[] = 'الانجليزية';
                                break;
                        }
                    }
                    return $q->whereIn('lang', $convertedLangs);
                }
            );
        }

        $teachersIds = $availablityQuery->pluck('teacher_id')->toArray();

        $results = $userQuery->where($where);
        // $results = $userQuery->whereIn('id', $teachersIds)->where($where);

        if ($request->sort_by && $request->sort_by == 'asc') {
            $userQuery->orderBy('created_at', 'ASC');
        } else {
            $userQuery->orderBy('created_at', 'DESC');
        }

        $results = $userQuery->paginate(perPage: 10);

        if ($results->isEmpty()) {
            return $this->success((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(new UserCollection($results));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('api::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($role, $id)
    {
        $role_id = match ($role) {
            'teacher' => User::TEACHER,
            'student' => User::STUDENT,
            'parent' => User::PARENT,
        };

        $result = User::where('id', $id)
            ->with([
                'experiences',
                'stages',
                'curriculums',
                'langs',
                'subjectPricing',
                'subjectPricing.subject',
                'userRates',
                'userRates.author',
                'availabilties'
            ])
            ->where('role_id', $role_id)
            ->where('status', 'active')
            ->first();

        if (!$result) {
            return $this->error((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(new UserResource($result));
    }

    public function availablity_slots(Request $request, $role, $id)
    {
        $role_id = match ($role) {
            'teacher' => User::TEACHER,
            'student' => User::STUDENT,
            'parent' => User::PARENT,
        };

        $user = User::where('role_id', $role_id)->find($id);

        $classes = TeacherGroup::where(function ($q) {
            $q->where('class_start_time', '>', now())
                ->orWhere('end_date', '>', now());
        })
            ->get();

        $availabilityQuery = TeacherAvailability::query()->where('teacher_id', $id)->whereDate('date', '>=', today());

        $paginator = $availabilityQuery->paginate(10);

        $slots = $paginator->getCollection()->groupBy('date');

        $bufferTime = $user->details()->firstOrCreate()->lesson_buffer_time;

        $results = [];

        foreach ($slots as $key => $slotGroup) {

            $date = parseDate($key)->format('Y-m-d');
            $day  = parseDate($date)->format('D');

            $slotArray = [
                'date'  => $date,
                'slots' => [],
            ];

            $latestTime = null;

            foreach ($slotGroup as $value) {

                $start = parseDate("$date $value->from_time");
                $end   = parseDate("$date $value->to_time");

                if ($latestTime === null || $latestTime < $start) {
                    $latestTime = $start;
                }

                while ($latestTime->lte($end)) {

                    $slotStart = $latestTime->copy();
                    $slotEnd   = $slotStart->copy()->addMinutes(60);

                    $latestTime = $slotStart->copy()->addMinutes(60 + $bufferTime);

                    $timeString = $slotStart->format("H:i:s");

                    $isAvailable = !$classes->contains(function (TeacherGroup $class) use ($date, $timeString, $slotStart, $day) {

                        if ($class->type !== 'package') {

                            $classStart = parseDate($class->class_start_time);
                            $classEnd   = $classStart->copy()->addMinutes($class->duration_minutes);

                            $slotDateTime = parseDate("$date $timeString");

                            return $classStart->lte($slotDateTime) && $classEnd->gt($slotDateTime);
                        }

                        if ($class->type === 'package') {

                            return $class->schedule_time === $timeString
                                && in_array($day, $class->schedule_days ?? []);
                        }

                        return false;
                    });

                    $slotArray['slots'][] = [
                        'time'         => $slotStart->translatedFormat('h:i A'),
                        'is_available' => $isAvailable,
                    ];
                }
            }

            $results[] = $slotArray;
        }

        if (!$results) {
            return $this->success((object) [], _('ms_lang.no_results_found'));
        }

        $paginator->setCollection(collect($results));

        return $this->success(new TeacherAvailabilityCollection($paginator));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('api::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    public function inviteLink(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $user = Auth::guard('api')->user();

        $balance = $user->balance()->firstOrCreate();

        $referralTransactions = Transaction::query()
            ->where('to_user_id', $user->id)
            ->where('type', Transaction::TYPE_REFERRAL_EARN);

        if (!$user->referral_code) {
            $referralCode = self::generateReferralCode();
            $user->referral_code = $referralCode;
            $user->save();
        }

        return $this->success((object) [
            'earnings' => $referralTransactions->sum('amount'),
            'link' =>  url("referral_link/{$user->referral_code}"),
        ]);
    }

    public static function generateReferralCode(): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxAttempts = 100;
        $codeLength = 10;

        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            $code = '';

            for ($i = 0; $i < $codeLength; $i++) {
                $code .= $characters[rand(0, strlen($characters) - 1)];
            }


            if (!User::where('referral_code', $code)->exists()) {
                return $code;
            }
        }

        $timestamp = substr((string) time(), -4);
        $baseCode = '';

        for ($i = 0; $i < ($codeLength - 4); $i++) {
            $baseCode .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $baseCode . $timestamp;
    }
}
