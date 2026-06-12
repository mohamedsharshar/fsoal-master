<?php

use App\Models\CountryCity;
use App\Models\Enrollment;
use App\Models\UserRate;
use Illuminate\Support\Facades\Route;
use Modules\Api\Http\Controllers\ApiController;
use Modules\Api\Http\Controllers\AuthController;
use Modules\Api\Http\Controllers\ChatController;
use Modules\Api\Http\Controllers\ClassController;
use Modules\Api\Http\Controllers\CountryCityController;
use Modules\Api\Http\Controllers\CurriculumController;
use Modules\Api\Http\Controllers\EnrollmentController;
use Modules\Api\Http\Controllers\ExperienceController;
use Modules\Api\Http\Controllers\FavoriteController;
use Modules\Api\Http\Controllers\NotificationController;
use Modules\Api\Http\Controllers\QuestionGroupController;
use Modules\Api\Http\Controllers\QuizController;
use Modules\Api\Http\Controllers\StageController;
use Modules\Api\Http\Controllers\SubjectController;
use Modules\Api\Http\Controllers\UserController;
use Modules\Api\Http\Controllers\UserRateController;
use Modules\Api\Http\Controllers\WalletController;

Route::prefix('v1')->group(function () {

    Route::post('contact-us', []);

    Route::prefix('auth')->group(function () {

        Route::post('register', action: [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('login/google', [AuthController::class, 'googleAuth']);
        Route::post('forgot_password', [AuthController::class, 'forgot_password']);
        Route::post('send_otp', [AuthController::class, 'send_otp']);
        Route::post('verify_otp', [AuthController::class, 'verify_otp']);

        Route::middleware('auth:api')->group(function () {

            Route::group([
                'prefix' => 'notifications',
                // 'middleware' => 'auth:api',
            ], function () {

                Route::get('/', [NotificationController::class, 'index']);
                Route::post('/{id}/read', [NotificationController::class, 'update']);
            });

            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('profile', [AuthController::class, 'profile']);
            Route::post('profile/edit', [AuthController::class, 'updateProfile']);
            Route::post('profile/recieve-email', [AuthController::class, 'recieveNewEmail']);
            Route::post('profile/update-email', [AuthController::class, 'updateEmail']);
            Route::post('update_location', [AuthController::class, 'updateLocation']);
            Route::post('edit_password', [AuthController::class, 'updatePassword']);
        });
    });

    Route::group([
        'prefix' => 'stages',
    ], function () {
        Route::get('/', [StageController::class, 'index']);
        Route::get('/{id}', [StageController::class, 'show']);
    });

    Route::group([
        'prefix' => 'subjects',
    ], function () {
        Route::get('/', [SubjectController::class, 'index']);
        Route::get('/{id}', [SubjectController::class, 'show']);
    });

    Route::group([
        'prefix' => 'countries_cities',
    ], function () {

        Route::get('/', [CountryCityController::class, 'index']);
        Route::get('/{id}', [CountryCityController::class, 'show']);
    });

    Route::group([
        'prefix' => 'curriculums',
    ], function () {

        Route::get('/', [CurriculumController::class, 'index']);
        // Route::get('/current', [CurriculumController::class, 'current']);
        Route::get('/{id}', [CurriculumController::class, 'show']);
    });

    Route::group([
        'prefix' => 'users',
    ], function () {

        Route::group([
            'middleware' => 'auth:api',
        ], function () {
            Route::get('/referral_link', [UserController::class, 'inviteLink']);
            Route::get('/favorites/{type}', [FavoriteController::class, 'index']);
            Route::post('/favorites/{type}', [FavoriteController::class, 'update']);
        });

        Route::get('/{role}/', [UserController::class, 'index']);
        Route::get('/{role}/{id}', [UserController::class, 'show']);
        Route::get('/{role}/{id}/availabilities', [UserController::class, 'availablity_slots']);
    });

    Route::group([
        'prefix' => 'experiences',
    ], function () {
        Route::get('/{id}', [ExperienceController::class, 'index']);
    });

    Route::group([
        'prefix' => 'reviews',
    ], function () {
        Route::post('/', [UserRateController::class, 'store'])->middleware('auth:api');
        Route::get('/{id}', [UserRateController::class, 'index']);
    });

    Route::group([
        'prefix' => 'classes',
    ], function () {
        Route::get('/{type}', [ClassController::class, 'index']);
        Route::get('/{type}/{id}', [ClassController::class, 'show']);
        Route::get('/{type}/{id}/join', [ClassController::class, 'join'])
            ->middleware('auth:api');
    });

    Route::group([
        'prefix' => 'enrollments',
        'middleware' => 'auth:api',
    ], function () {
        Route::post('/{id}/cancel', [EnrollmentController::class, 'cancel']);
        Route::post('/{type}/submit', [EnrollmentController::class, 'store']);
        Route::post('/{type}/create-order', [EnrollmentController::class, 'createOrder']);
        Route::get('/', [EnrollmentController::class, 'index']);
    });

    Route::group([
        'prefix' => 'wallet',
        'middleware' => 'auth:api',
    ], function () {
        Route::get('/', [WalletController::class, 'index']);
        Route::get('/transactions', [WalletController::class, 'transactions']);
        Route::post('/charge', [WalletController::class, 'store']);
    });

    Route::group([
        'prefix' => 'quizzes',
        'middleware' => 'auth:api',
    ], function () {
        Route::get('/', [QuizController::class, 'index']);
        Route::get('/attempts/{attemptId}', [QuizController::class, 'show']);
        Route::get('/homeworks', [QuizController::class, 'homeworksIndex']);
        Route::get('/{id}/start', [QuizController::class, 'start']);
        Route::post('/{id}/end', [QuizController::class, 'end']);
    });

    Route::group([
        'prefix' => "questions",
        'middleware' => 'auth:api',
    ], function () {

        Route::group([
            'prefix' => '/groups',
        ], function () {
            Route::get('/', [QuestionGroupController::class, 'index']);
            Route::post('/store', [QuestionGroupController::class, 'store']);

            Route::post('/{id}/add', [QuestionGroupController::class, 'storeQuestion']);
            Route::post('/{id}/delete', [QuestionGroupController::class, 'deleteQuestion']);
        });

        Route::post('/{id}/report', [QuizController::class, 'reportQuestion']);
        Route::post('/{id}/answer', [QuizController::class, 'submitAnswer']);
    });

    Route::group([
        'prefix' => 'chats',
        'middleware' => 'auth:api',
    ], function () {
        Route::get('/', [ChatController::class, 'index']);
        Route::post('/', [ChatController::class, 'store']);

        Route::get('/messages', [ChatController::class, 'show']);
        Route::post('/message', [ChatController::class, 'messageStore']);
    });
});
