<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Google_Client;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\UserDetail;
use App\Models\Verification;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Modules\Auth\Emails\VerifyUserMail;
use Modules\Auth\Emails\WelcomeUserMail;
use Modules\Auth\Emails\PasswordChangeNotification;

class AuthController extends Controller
{
    use ApiResponse;
    public function register(Request $request)
    {
        // try {
        $requestedLocale = strtolower((string) $request->header('lang'));

        $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

        App::setLocale($locale);

        $validator = Validator::make($request->all(), [
            'type' => ['required', 'string', 'in:student,parent'],
            'img' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'full_name' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
            ],
            'password' => [
                'required',
                'min:8',
                'max:30',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!])[A-Za-z\d@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!]+$/',
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before:-25 years',
            ],
            'phone' => ['required', 'string', 'max:50', 'unique:users,phone'],
            'gender' => 'required|in:male,female',
            'curriculum_id' => ['required', 'integer', 'exists:curriculums,id'],
            'stage_id' => ['required', 'integer', 'exists:stages,id'],
            'mailme' => 'nullable',
        ], [
            'full_name.required' => __('auth.full_name.required'),
            'full_name.min' => __('auth.full_name.min'),
            'full_name.max' => __('auth.full_name.max'),
            'full_name.regex' => __('auth.full_name.regex'),

            'img.image' => __('ms_lang.Image must be an Image'),

            'password.required' => __('auth.password.required'),
            'password.regex' => __('auth.password.regex'),
            'password.min' => __('auth.password.min'),
            'password.max' => __('auth.password.max'),

            'date_of_birth.required' => __('auth.date_of_birth.required'),
            'date_of_birth.date' => __('auth.date_of_birth.date'),
            'date_of_birth.before' => __('auth.date_of_birth.before'),

            'gender.required' => __('auth.gender.required'),
            'gender.in' => __('auth.gender.in'),
        ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first(), 200);
        }

        if ($request->hasFile('img')) {
            $fileName = time() . '.' . $request->file('img')->getClientOriginalExtension();
            $path = $request->file('img')->storeAs('', $fileName, 'public');
        } else {
            $path = null;
        }

        $data = $validator->getData();

        $role_id = $data['type'] == 'student' ? User::STUDENT : User::PARENT;

        $data['img'] = $path;

        $userName = 'parent_' . Str::random(5);
        $user = User::create([
            'name' => $data['full_name'],
            'name_en' => $data['full_name'],
            'lname' => $data['full_name'],
            'phone' => $data['phone'],
            'username' => $userName,
            'password' => Hash::make($data['password']),
            'gender' => $data['gender'],
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'role_id' => $role_id,
            'register_steps' => 1,
            'status' => 'pending',
            'img' => $data['img'],
        ]);

        $userDetail = UserDetail::updateOrCreate([
            'user_id' => $user->id,
        ]);

        if ($role_id == User::STUDENT) {
            UserCurriculumSubject::create([
                'user_id' => $user->id,
                'stage_id' => $data['stage_id'],
                'subject_id' => 0,
                'curriculum_id' => $data['curriculum_id'],
                'lang_id' => 0
            ]);
        }

        $userLangHeader = strtolower((string) $request->header('lang'));
        $userLang = in_array($userLangHeader, ['ar', 'en']) ? $userLangHeader : 'ar';

        $this->saveCodeAndSendEmailOrSms($user);

        $token = $user->createToken('api')->accessToken;

        $user = User::with(['curriculums', 'stages'])
            ->find($user->id);

        return $this->success([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], __('ms_lang.Registered successfully'), 200);
        // } catch (\Throwable $e) {
        //     return $this->error($e->getMessage());
        //     return $this->error((object) [], _('ms_lang.Unable to register at the moment'), 500);
        // }
    }

    //-------------------------------------------------------------------

    public function login(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));

            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

            App::setLocale($locale);

            $validator = Validator::make($request->all(), [
                'email' => ['nullable', 'email', 'required_without:phone'],
                'phone' => ['nullable', 'string', 'required_without:email'],
                'password' => ['required', 'string'],
                // 'user_type' => ['required', 'string', 'in:student,parent'],
            ]);

            $query = User::query();

            $user = $request->filled('email')
                ? $query->where('email', $request->email)
                : $query->where('phone', $request->phone);

            $user = $query->first();

            if (!($user && in_array($user->role_id, [User::STUDENT, User::PARENT]) && Hash::check($request->password, $user->password))) {
                return $this->error((object) [], 'Invalid credentials', 200);
            }

            if ($user->status == 'pending') {
                $this->saveCodeAndSendEmailOrSms($user);
            }

            if (!$user->status = 'active') {
                return $this->error((object) [], _('ms_lang.Your account is pending approval'), 200);
            }

            $tokenName = 'api';
            $token = $user->createToken($tokenName)->accessToken;

            $user = User::with(['curriculums', 'stages'])
                ->find($user->id);

            return $this->success([
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], __('ms_lang.Logged in successfully'));
        } catch (\Throwable $e) {

            return $this->error((object) [], $e->getMessage(), 500);
        }
    }

    //-------------------------------------------------------------------
    public function profile(Request $request)
    {
        $requestedLocale = strtolower((string) $request->header('lang'));
        $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

        app()->setLocale($locale);
        $user = User::with(['curriculums', 'stages'])
            ->find(Auth::guard('api')->id());

        return $this->success(new UserResource($user), __('ms_lang.Profile data'));
    }

    //-------------------------------------------------------------------

    public function logout(Request $request)
    {
        $token = $request->user()->token();

        if ($token) {
            $token->revoke();
        }

        return $this->success(null, __('ms_lang.Logged out'));
    }

    //---------------------------------------------------------------------

    public function updateLocation(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $validator = Validator::make($request->all(), [
                'lat' => ['required', 'numeric', 'between:-90,90'],
                'long' => ['required', 'numeric', 'between:-180,180'],
                'address' => ['required', 'string', 'max:500'],
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 200);
            }

            $user = Auth::guard('api')->user();
            /** @var User $user */

            if (!$user) {
                return $this->error((object) [], _('ms_lang.Unauthenticated'), 200);
            }

            $user->update([
                'lat' => $request->lat,
                'long' => $request->long,
                'address' => $request->address,
            ]);

            return $this->success([
                'lat' => $user->lat,
                'long' => $user->long,
                'address' => $user->address,
                'updated_at' => $user->updated_at,
            ], __('ms_lang.Location updated successfully'));
        } catch (\Throwable $e) {
            return $this->error((object) [], _('ms_lang.Unable to update location'), 500);
        }
    }
    //--------------------------------------------------------------------
    public function updateProfile(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $user = Auth::guard('api')->user();
            //dd($user);
            if (!$user) {
                return $this->error((object) [], _('ms_lang.Unauthenticated'), 200);
            }

            $validator = Validator::make($request->all(), [
                'full_name' => ['required', 'string', 'max:255'],
                'curriculum_id' => ['required', 'exists:countries_cities,id'],
                // 'email' => ['sometimes', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'stage_id' => ['required', 'integer', 'exists:stages,id'],
                'gender' => ['required', 'in:male,female'],
                'img' => ['nullable', 'image', 'max:5120']
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), __('ms_lang.Validation Failed'), 200);
            }

            $data = $validator->getData();

            if ($data['img'] ?? false) {
                $fileName = time() . '.' . $data['img']->getClientOriginalExtension();
                $data['img'] = $data['img']->storeAs('', $fileName, 'public');
            }

            $user->fill([
                'name' => $data['full_name'],
                'name_en' => $data['full_name'],
                // 'country_id' => $data['country_id'],
                'gender' => $data['gender'],
            ]);

            if ($data['img'] ?? false) {
                $user->img = $data['img'];
            }

            $user->save();

            if ($user->role_id === User::STUDENT) {
                UserCurriculumSubject::updateOrCreate([
                    'user_id' => $user->id,
                ], [
                    'stage_id' => $data['stage_id'],
                    'subject_id' => 0,
                    'curriculum_id' => $data['curriculum_id'],
                    'lang_id' => 0
                ]);
            }

            $user = User::with(['curriculums', 'stages'])
                ->find($user->id);

            return $this->success(new UserResource($user), __('ms_lang.Updated Successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {

            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            // throw $e;
            return $this->error((object) [], $e, 500);
        }
    }

    //---------------------------------------------------------------------

    //--------------------------------------------------------------------
    public function recieveNewEmail(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $user = Auth::guard('api')->user();
            //dd($user);
            if (!$user) {
                return $this->error((object) [], _('ms_lang.Unauthenticated'), 200);
            }

            $validator = Validator::make($request->all(), [
                'email' => ['required_without:phone', 'nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'phone' => ['required_without:email', 'nullable', 'max:255', 'unique:users,phone,' . $user->id]
            ]);

            if ($validator->fails()) {
                return $this->error((object) [], $validator->errors()->first(), 200);
            }

            $data = $validator->getData();

            // $user->fill([
            //     'email' => $data['email'] ?? $user->email,
            //     'phone' => $data['phone'] ?? $user->phone,
            // ]);

            // $user->save();

            $this->saveCodeAndSendEmailOrSms($user, $data['email'] ?? null, $data['phone'] ?? null);

            if (isset($data['email'])) {
                return $this->success(new UserResource($user), __('ms_lang.Email Updated Successfully'));
            } else {
                return $this->success(new UserResource($user), __('ms_lang.Phone Updated Successfully'));
            }
        } catch (\Illuminate\Validation\ValidationException $ve) {

            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            // throw $e;
            return $this->error((object) [], $e, 500);
        }
    }

    public function updateEmail(Request $request)
    {
        $requestedLocale = strtolower((string) $request->header('lang'));

        $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

        app()->setLocale($locale);

        $user = Auth::guard('api')->user();
        //dd($user);
        if (!$user) {
            return $this->error((object) [], _('ms_lang.Unauthenticated'), 200);
        }

        $validator = Validator::make($request->all(), [
            'email' => ['required_without:phone', 'nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['required_without:email', 'nullable', 'max:255', 'unique:users,phone,' . $user->id]
        ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first(), 200);
        }

        $data = $validator->getData();

        $user->fill([
            'email' => $data['email'] ?? $user->email,
            'phone' => $data['phone'] ?? $user->phone,
        ]);

        $user->save();

        if (isset($data['email'])) {
            return $this->success(new UserResource($user), __('ms_lang.Email Updated Successfully'));
        } else {
            return $this->success(new UserResource($user), __('ms_lang.Phone Updated Successfully'));
        }
    }

    //---------------------------------------------------------------------
    public function updatePassword(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));

            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

            app()->setLocale($locale);

            $validator = Validator::make($request->all(), [
                'current_password' => ['nullable', 'string'],
                'new_password' => [
                    'required',
                    'min:8',
                    'max:30',
                    'confirmed',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!])[A-Za-z\d@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!]+$/',
                ],
                'new_password_confirmation' => [
                    'required',
                    'min:8',
                    'max:30',
                ]
            ]);

            $data = $validator->getData();
            $user = Auth::guard('api')->user();

            if ($validator->fails()) {
                return $this->error($validator->errors(), __('ms_lang.Validation Failed'), 200);
            }

            if (!$user) {
                return $this->error((object) [], _('ms_lang.Unauthenticated'), 200);
            }

            // Verify current password
            if (($data['current_password'] ?? false) && !Hash::check($request->current_password, $user->password)) {
                return $this->error((object) [], _('ms_lang.Current password is incorrect'), 200);
            }

            // Check if new password is different from current password
            if (Hash::check($request->new_password, $user->password)) {
                return $this->error((object) [], _('ms_lang.New password must be different from current password'), 200);
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->new_password),
            ]);

            return $this->success((object) [], _('ms_lang.Password updated successfully'));
        } catch (\Throwable $e) {
            return $this->error((object) [], _('ms_lang.Unable to update password'), 500);
        }
    }

    //---------------------------------------------------------------------

    public function googleAuth(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));

            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

            app()->setLocale($locale);

            $data = $request->validate([
                'id_token' => ['required', 'string'],
            ]);

            $client = new Google_Client([
                'client_id' => config('services.google.client_id'),
            ]);

            $payload = $client->verifyIdToken($data['id_token']);

            if (!$payload) {
                return $this->error((object) [], 'Invalid Google token', 401);
            }

            if ($payload['aud'] !== config('services.google.client_id')) {
                return $this->error((object) [], 'Invalid token audience', 401);
            }

            if ($payload['exp'] < time()) {
                return $this->error((object) [], 'Token expired', 401);
            }

            if (empty($payload['email_verified']) || !$payload['email_verified']) {
                return $this->error((object) [], 'Email not verified', 403);
            }

            if (!in_array($payload['iss'], [
                'https://accounts.google.com',
                'accounts.google.com'
            ])) {
                return $this->error((object) [], 'Invalid token issuer', 401);
            }

            $user = User::where('google_id', $payload['sub'])
                ->orWhere('email', $payload['email'])
                ->first();

            if ($user) {
                $user->update([
                    'google_id' => $payload['sub'],
                    'name' => $payload['given_name'] ?? $user->name,
                    'lname' => $payload['family_name'] ?? $user->lname,
                    'img' => $payload['picture'] ?? $user->img,
                ]);
            } else {
                $user = User::create([
                    'google_id' => $payload['sub'],
                    'email' => $payload['email'],
                    'name' => $payload['given_name'] ?? '',
                    'lname' => $payload['family_name'] ?? '',
                    'img' => $payload['picture'] ?? null,
                ]);
            }

            $tokenName = 'api';
            $token = $user->createToken($tokenName)->accessToken;

            return $this->success([
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], 'User Logged in successfully');
        } catch (\Throwable $e) {
            return $this->error((object) [], 'Unable to authenticate with Google', 500);
        }
    }

    //---------------------------------------------------------------------

    //---------------------------------------------------------------------

    public function forgot_password(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));

            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

            app()->setLocale($locale);

            $data = $request->validate([
                'phone' => ['required_without:email', 'exists:users,phone'],
                'email' => ['required_without:phone', 'exists:users,email'],
            ]);

            $user = User::when(
                $data['phone'] ?? false,
                fn($q) => $q
                    ->where('phone', $data['phone'])
            )
                ->when(
                    $data['email'] ?? false,
                    fn($q) => $q
                        ->where('email', $data['email'])
                )
                ->first();

            $this->saveCodeAndSendEmailOrSms($user);

            $tokenName = 'api';
            $token = $user->createToken($tokenName)->accessToken;

            return $this->success([
                // 'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], '');

            if ($user->email) {
                Mail::to($user->email)->send(new PasswordChangeNotification(now()->format('F j, Y, g:i A')));
            }

            return $this->success((object) [], _('ms_lang.password_updated'));
        } catch (\Throwable $e) {
            return $this->error((object) [], _('ms_lang.Unable to update password'), 500);
        }
    }

    //---------------------------------------------------------------------

    public function send_otp(Request $request)
    {

        try {

            $requestedLocale = strtolower((string) $request->header('lang'));

            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

            app()->setLocale($locale);

            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
            } else {
                $data = $request->validate([
                    'phone' => ['required_without:email', 'string', 'max:50', 'exists:users,phone'],
                    'email' => ['required_without:phone', 'string', 'email', 'exists:users,email']
                ]);

                $user = User::where('phone', $data['phone'])
                    ->when(
                        $data['email'] ?? false,
                        fn($q) => $q
                            ->orWhere('email', $data['email'])
                    )
                    ->first();
            }

            $recentRequests = Verification::where('phone', $user->phone)
                ->when($user->email, fn($q) => $q->orWhere('email', $user->email))
                ->where('created_at', '>=', now()->subHour())
                ->get();

            if (!$user) {

                return $this->error((object) [], _('ms_lang.no_users_with_this_number'), 200);
            }

            // dd($recentRequests->count());
            if ($recentRequests->count() > 3) {
                return $this->error((object) [], _('ms_lang.recieved_maximum_otp_sent'));
            }

            $verification = Verification::create([
                'type' => $user->role_id == '4' ? 'student' : 'parent',
                'user_id' => $user->id,
                // 'code' => rand(100000, 999999),
                'code' => 455566,
                'token' => Str::random(60),
                'email' => $user->email,
                'phone' => $user->phone,
                'expire' => time() + 60 * 60,
            ]);

            // Mail::to($user->email)->send(new VerifyUserMail($verification, $user));

            return $this->success((object) [
                'opt_count' => $recentRequests->count()
            ], __('ms_lang.OTP Sent successfully'));
        } catch (\Throwable $th) {
            //throw $th;
            return $this->error((object) [], _('ms_lang.Unable to verify OTP'), 500);
        }
    }

    public function verify_otp(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'otp' => ['required', 'integer'],
            ]);

            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
            } else {
                $validator = Validator::make($request->all(), [
                    'phone' => ['required_without:email', 'string', 'max:50', 'exists:users,phone'],
                    'email' => ['required_without:phone', 'string', 'email', 'exists:users,email']
                ]);

                if ($validator->fails()) {
                    return $this->error($validator->errors(), $validator->errors()->first(), 200);
                }

                $data = $validator->getData();

                $user = User::where('phone', $data['phone'])
                    ->when(
                        $data['email'] ?? false,
                        fn($q) => $q
                            ->orWhere('email', $data['email'])
                    )
                    ->first();
            }

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 200);
            }

            $data = $validator->getData();

            $verification = Verification::where('user_id', $user->id)
                ->where('code', $data['otp'])
                ->where('created_at', '>=', now()->subHour())
                ->latest()
                ->first();

            if (!$verification) {
                return $this->error((object) [], _('ms_lang.Invalid OTP'), 200);
            };

            Auth::guard('api')->user()->update([
                // 'email_verified_at' => now(),
                'status' => 'active',
                'register_steps' => 8,
            ]);

            $verification->delete();

            return $this->success((object) [], _('ms_lang.OTP verified successfully'));
        } catch (\Throwable $th) {
            throw $th;
            return $this->error((object) [], _('ms_lang.Unable to verify OTP'), 500);
        }
    }

    // HELPERS ========================================================================

    public function saveCodeAndSendEmailOrSms($user, $email = null, $phone = null,)
    {
        $verification = Verification::create([
            'type' => $user->role_id == '4' ? 'student' : 'parent',
            'user_id' => $user->id,
            // 'code' => rand(100000, 999999),
            'code' => 455566,
            'token' => Str::random(60),
            'email' => $email ?: $user->email,
            'phone' => $phone ?: $user->phone,
            'expire' => time() + 60 * 60,
        ]);

        if ($user->email) {
            Mail::to($user->email)->send(new VerifyUserMail($verification, $user));
        }
    }
}
