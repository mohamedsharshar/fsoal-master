<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\TelrPaymentService;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Http\Resources\TeacherGroupResource;
use App\Models\Enrollment;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $query = TeacherGroup::query();

        $with = [
            'subject',
            'lessonPlan',
            'teacher',
            'teacher.userRates',
            // 'teacher.user_average_rating',
            // 'units',
            // 'units.lesson_plans',
            'curriculum',
        ];

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->search && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date) {
            $query->whereDate('class_start_time', $request->date);
        }

        if ($request->subject) {
            $query->where('subject_id', $request->subject);
        }

        if ($request->price) {
            $price = explode(',', $request->price);

            $minPrice = $price[0];
            $maxPrice = $price[1];

            $query->whereHas(
                'subjectPricing',
                fn($q) => $q
                    ->whereBetween('price_per_student', [$minPrice, $maxPrice])
            );
        }

        if ($request->lang) {
            $langs = explode(',', $request->langs);

            $query->whereHas(
                'langs',
                fn($q) => $q
                    ->whereIn('language', $langs)
            );
        }

        $enrollments = Auth::guard('api')->user()->enrollments()->pluck('group_id')->toArray();

        $query->whereIn('id', $enrollments);

        $results = $query->with($with);

        if ($request->sort_by && $request->sort_by == 'asc') {
            $query->orderBy('created_at', 'ASC');
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $results = $query->paginate(perPage: 10);

        if ($results->isEmpty()) {
            return $this->success((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(TeacherGroupResource::collection($results));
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
    public function store(Request $request, $type)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $validator = $type != 'private'
            ? Validator::make($request->all(), [
                'class_id'   => ['required', 'integer', 'exists:teacher_groups,id'],
                'teacher_id' => ['required', 'integer', 'exists:users,id'],
                'transaction_id' => ['required', 'integer', 'exists:transactions,id'],
                'status' => ['required'],
            ])
            : Validator::make($request->all(), [
                'teacher_id' => ['required', 'integer', 'exists:users,id'],
                'subject_id' => ['required', 'integer', 'exists:subjects,id'],
                'time'       => ['required'],
                'question'   => ['string', 'nullable'],
                'status' => ['required'],
                'transaction_id' => ['required', 'integer', 'exists:transactions,id']
            ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first(), 200);
        }

        $data = $validator->getData();

        $user = Auth::guard('api')->user();

        $teacher = User::find($data['teacher_id']);

        $transaction = Transaction::find($data['transaction_id']);


        if ($data['status'] == 'failed') {
            $transaction->update([
                'status' => Transaction::getStatusMatch($data['status']),
            ]);
            return $this->error((object) [], __('ms_lang.error_occured_when_transaction'));
        }

        $teacherBalance = $teacher->balance()->firstOrCreate();

        $teacherBalance->update([
            'balance_money' => $teacherBalance->balance_money + $transaction->amount
        ]);

        $transaction->update([
            'status' => Transaction::getStatusMatch($data['status']),
            'telr_status' => 'paid',
        ]);

        $meeting_id = 'bbb-' . time() . '-' . \Illuminate\Support\Str::random(10);

        if ($type == 'private') {
            $class = TeacherGroup::create([
                'teacher_id'        => $data['teacher_id'],
                'title'             => "Private {$teacher->name} and {$user->name}",
                'type'              => $type,
                'subject_id'        => $data['subject_id'],
                'duration_minutes'  => 60,
                'price_per_student' => $teacher->subjectPricing->where('subject_id', $data['subject_id'])->first()?->hourly_rate,
                // 'currancy'          => 'SAR',
                'status'            => 'published',
                // 'class_notes'       => $data['question'],
                'class_start_time'  => $data['time'],
                'student_id'        => $user->id,
                'moderator_link'    => env('APP_URL') . "/communication/bbb-links/{$meeting_id}",
                'student_link'      => env('APP_URL') . "/communication/bbb-links/{$meeting_id}",
                'recording_link'    => env('APP_URL') . "/recordings/{$meeting_id}",
            ]);
        } else {
            $class = TeacherGroup::where('type', $type)->find($data['class_id']);

            if (!$class || $class->status != 'published') {
                return $this->error((object) [], _('ms_lang.class_not_found'), 200);
            }

            if ($class->max_students < $class->enrollments()->count()) {
                return $this->error((object) [], _('ms_lang.no_available_seats'), 200);
            }
        }

        if ($class->enrollments()
            ->where('student_id', Auth::id())
            ->whereNull('cancelled_at')->exists()
        ) {
            return $this->success((object) [], _('ms_lang.youve_already_enrolled'), 200);
        }

        $enrollment = Enrollment::create([
            'teacher_id' => $teacher->id,
            'group_id' => $class->id,
            'student_id' => $user->id,
            'status' => 'confirmed',
            'notes' => $data['question'] ?? null,
            'joined_at' => now(),
            'confirmed_at' => now(),
        ]);

        if ($enrollment) {
            return $this->success((object) [], _('ms_lang.class_enrolled_successfully'), 200);
        } else {
            return $this->error((object) [], _('ms_lang.failed_while_enrollment'));
        }
    }

    public function createOrder(Request $request, $type)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $validator = $type != 'private'
            ? Validator::make($request->all(), [
                'class_id'   => ['required', 'integer', 'exists:teacher_groups,id'],
                'teacher_id' => ['required', 'integer', 'exists:users,id'],
            ])
            : Validator::make($request->all(), [
                'teacher_id' => ['required', 'integer', 'exists:users,id'],
                'subject_id' => ['required', 'integer', 'exists:subjects,id'],
                'time'       => ['required'],
                'question'   => ['nullable', 'string'],
            ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first(), 200);
        }

        $data = $validator->getData();

        $user = Auth::guard('api')->user();

        if ($data['class_id'] ?? false) {
            $class = TeacherGroup::find($data['class_id']);
            if ($class->type == 'package') {
                $time = $class->schedule_time;
                $date = $class->start_date;
            } else {
                $time = parseDate($class->class_start_time)?->format('H:i:s');
                $date = parseDate($class->class_start_time)?->format('Y-m-d');
            }
        }

        $teacher = User::find($data['teacher_id']);

        if (isset($data['class_id'])) {
            $class = TeacherGroup::where('type', $type)->find($data['class_id']);

            if (!$class || $class->status != 'published') {
                return $this->error((object) [], _('ms_lang.class_not_found'), 200);
            }

            if ($class->max_students < $class->enrollments()->count()) {
                return $this->error((object) [], _('ms_lang.no_available_seats'), 200);
            }
        }

        if (
            isset($class) && $class->enrollments()
            ->where('student_id', Auth::id())
            ->whereNull('cancelled_at')->exists()
        ) {
            return $this->error((object) [], _('ms_lang.youve_already_enrolled'), 200);
        }

        $amount = isset($class)
            ? $class->price_per_student
            : $teacher->subjectPricing->where('subject_id', $data['subject_id'])->first()?->hourly_rate;

        if (!isset($class) && !$teacher->subjectPricing->where('subject_id', $data['subject_id'])->first()?->hourly_rate) {
            return $this->error((object) [], __('ms_lang.teacher_doesnt_have_price_for_subject'));
        }

        $cartId = "cart_" . now() . Auth::id();

        $client = new Client();

        $body = [
            'test' => true,
            'amount' => [
                'currency' => 'SAR',
                'value' => $amount,
            ],
            'customer' => [
                'name' => [
                    'title' => 'MR/s',
                    'firstName' => $user->name,
                    'lastName' => $user->lname,
                ],
                'address' => [
                    'line1' => Auth::user()?->addresses[0]?->adress_line1 ?? 'not address line 1',
                    'line2' => '',
                    'line3' => '',
                    'city' => Auth::user()?->addresses[0]?->city ?? 'default city',
                    'state' => Auth::user()?->addresses[0]?->state ?? 'default state',
                    'country' => /*Auth::user()?->addresses[0]?->country ??*/ 'EG',
                    'areacode' => Auth::user()?->addresses[0]?->postal_code ?? '12345',
                ],
                'ref' => 'werssjd',
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'transactionType' => 'SALE',
            'cartId' => $cartId,
            'description' => "Book class" . (isset($class) ? $class->title : 'Private'),
        ];


        $payment = $client->request('POST', 'https://secure.telr.com/api/v1/orders', [
            'body' => json_encode($body),
            'headers' => [
                'accept' => 'application/json',
                'authorization' => 'Basic MzMyNjg6MlFmTiN0d0h0NUBOZHd4cQ==',
                'content-type' => 'application/json',
            ],
        ]);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'type' => $type = 'private'
                ? Transaction::TYPE_BOOK_LESSON
                : Transaction::TYPE_BOOK_PRIVATE_LESSON,
            'amount' => $amount ?? 0, //
            'status' => Transaction::STATUS_PENDING,
            'payment_method' => 'telr', // or wallet
            'lesson_id' => $class?->id ?? null,
            'description' => "Book class" . ($class?->title ?? "Private with {$teacher->name}"),
            'from_user_id' => Auth::user()->id ?? null,
            'to_user_id' => $data['teacher_id'] ?? null,
            'telr_ref' => $ref ?? null,
            'telr_cart_id' => $cartId,
            'telr_status' => 'unpaid',
        ]);

        return $this->success([
            'transaction_id' => $transaction->id,
            'telr' => json_decode($payment->getBody())
        ]);

        // if ($payment['success']) {
        //     return $this->success((object) $payement, _('ms_lang.payment_created_successfully'));
        // }
    }

    public function createSession(Request $request, $type)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $validator = $type != 'private'
            ? Validator::make($request->all(), [
                'class_id'   => ['required', 'integer', 'exists:teacher_groups,id'],
                'teacher_id' => ['required', 'integer', 'exists:users,id'],
            ])
            : Validator::make($request->all(), [
                'teacher_id' => ['required', 'integer', 'exists:users,id'],
                'subject_id' => ['required', 'integer', 'exists:subjects,id'],
                'time'       => ['required'],
                'question'   => ['nullable', 'string'],
            ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first(), 200);
        }

        $data = $validator->getData();

        $user = Auth::guard('api')->user();

        if ($data['class_id'] ?? false) {
            $class = TeacherGroup::find($data['class_id']);
            if ($class->type == 'package') {
                $time = $class->schedule_time;
                $date = $class->start_date;
            } else {
                $time = parseDate($class->class_start_time)?->format('H:i:s');
                $date = parseDate($class->class_start_time)?->format('Y-m-d');
            }
        }

        $teacher = User::find($data['teacher_id']);

        if (isset($data['class_id'])) {
            $class = TeacherGroup::where('type', $type)->find($data['class_id']);

            if (!$class || $class->status != 'published') {
                return $this->error((object) [], _('ms_lang.class_not_found'), 200);
            }

            if ($class->max_students < $class->enrollments()->count()) {
                return $this->error((object) [], _('ms_lang.no_available_seats'), 200);
            }
        }

        if (
            isset($class) && $class->enrollments()
            ->where('student_id', Auth::id())
            ->whereNull('cancelled_at')->exists()
        ) {
            return $this->error((object) [], _('ms_lang.youve_already_enrolled'), 200);
        }

        $amount = isset($class)
            ? $class->price_per_student
            : $teacher->subjectPricing->where('subject_id', $data['subject_id'])->first()?->hourly_rate;

        if (!isset($class) && !$teacher->subjectPricing->where('subject_id', $data['subject_id'])->first()?->hourly_rate) {
            return $this->error((object) [], __('ms_lang.teacher_doesnt_have_price_for_subject'));
        }

        $cartId = "cart_" . now() . Auth::id();

        $client = new Client();

        $body = [
            'test' => true,
            'method' => 'create',
            'store' => config('services.telr.store_id'),
            'authKey' => config('services.telr.auth_key'),
            'order' => [
                'test' => true,
                'currency' => 'SAR',
                'amount' => $amount,
                'cartId' => $cartId,
                'description' => "Book class" . (isset($class) ? $class->title : 'Private'),
            ],
            'customer' => [
                'name' => [
                    'title' => 'MR/s',
                    'firstName' => $user->name,
                    'lastName' => $user->lname,
                ],
                'address' => [
                    'line1' => Auth::user()?->addresses[0]?->adress_line1 ?? 'not address line 1',
                    'line2' => '',
                    'line3' => '',
                    'city' => Auth::user()?->addresses[0]?->city ?? 'default city',
                    'state' => Auth::user()?->addresses[0]?->state ?? 'default state',
                    'country' => /*Auth::user()?->addresses[0]?->country ??*/ 'EG',
                    'areacode' => Auth::user()?->addresses[0]?->postal_code ?? '12345',
                ],
                'ref' => Auth::id() ?? Str::random(5),
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'return' => [
                'authorised' => route('telr.success'),
                'declined' => route('telr.declined'),
                'cancelled' => route('telr.cancelled'),
            ],
        ];


        $response = $client->request('POST', 'https://secure.telr.com/gateway/order.json', [
            'body' => json_encode($body),
            'headers' => [
                'Content-Type' => 'application/json',
                'accept' => 'application/json',
            ],
        ]);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'type' => $type = 'private'
                ? Transaction::TYPE_BOOK_LESSON
                : Transaction::TYPE_BOOK_PRIVATE_LESSON,
            'amount' => $amount ?? 0, //
            'status' => Transaction::STATUS_PENDING,
            'payment_method' => 'telr', // or wallet
            'lesson_id' => $class?->id ?? null,
            'description' => "Book class" . ($class?->title ?? "Private with {$teacher->name}"),
            'from_user_id' => Auth::user()->id ?? null,
            'to_user_id' => $data['teacher_id'] ?? null,
            'telr_ref' => $ref ?? null,
            'telr_cart_id' => $cartId,
            'telr_status' => 'unpaid',
        ]);

        return $this->success([
            'transaction_id' => $transaction->id,
            'telr' => json_decode($payment->getBody())
        ]);

        // if ($payment['success']) {
        //     return $this->success((object) $payement, _('ms_lang.payment_created_successfully'));
        // }
    }

    public function cancel(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $validator = Validator::make($request->all(), [
            'reason'   => ['required', 'integer', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 200);
        }

        $data = $validator->getData();

        $enrollment = Enrollment::find($id);

        $auth = Auth::guard('api')->user();

        if (!in_array($enrollment->student_id, [$auth->id, ...$auth->children()->pluck('id')->toArray()])) {
            return $this->success((object) [], _('ms_lang.you_cant_cancel_enrollment'));
        }

        $enrollment->update([
            'cancelled_at' => now(),
            'cancelled_by' => $auth->id,
            'cancelled_reason' => $data['reason'],
        ]);

        return $this->success((object) [], _('ms_lang.enrollment_cancelled_successfully'));
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('api::show');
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
}
