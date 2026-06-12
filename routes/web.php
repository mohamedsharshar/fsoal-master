<?php

use App\Http\Controllers\TelrController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use JoisarJignesh\Bigbluebutton\Facades\Bigbluebutton;




// Route::get('/', function () {

//     return view('welcome');
// });




// Route::get('/test1', function () {

//    $bbb = Bigbluebutton();
//     $meetingID = 'omda';
// $info =Bigbluebutton::getServerInfo();

// dd($info);

//   $bb=  Bigbluebutton::isMeetingRunning([
//     'meetingID' => $meetingID,
// ]);

// dd($bb);
//     $createResult = $bbb->create([
//         'meetingID' => $meetingID,
//         'meetingName' => 'abc',
//         'moderatorPW' => 'mod',
//         'attendeePW' => 'stud',
//         'record' => false,
//         'duration' => 120
//     ]);

//     if (!$createResult) {
//         return back()->with('error', 'Failed to create room');
//     }

//     $joinUrl = $bbb->join([
//         'meetingID' => $meetingID,
//         'userName' => 'moderator',
//         'password' => 'mod'
//     ]);

//     return back()->with([
//         'teacher_link' => $joinUrl,
//         'meeting_id' => $meetingID,
//         'attendee_pw' => 'stud'
//     ]);



// //dd(1);
// //$bbb =  Bigbluebutton();
// // $d=Bigbluebutton::isMeetingRunning([
// //     'meetingID' => 'omda',
// // ]);
// //  $meetings = Bigbluebutton::all();
// // dd($meetings);
// // $live = Bigbluebutton::all();
// // dd($live);
// // dd($d);

// //dd(Bigbluebutton::isConnect());
// ;
//   //  $response = $bbb->all();
// //dd($response);
// if ($bbb->isConnect()) {
//     echo "✅ تم الاتصال بنجاح!";
//      $methods = get_class_methods($bbb);

//         echo "<pre>";
//         print_r($methods);
//         echo "</pre>";
// } else {
//     echo "❌ فشل الاتصال";
// }


// });
// web.php
// Route::get('/google/oauth/{user}', [GoogleSyncController::class, 'start'])->name('google.oauth.start');
// Route::get('/google/callback', [GoogleSyncController::class, 'callback'])->name('google.oauth.callback');
// Route::get('/google/disconnect/{user}', [GoogleSyncController::class, 'disconnect'])->name('google.disconnect');
// صفحة بتطلب من المستخدم التحقق
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Test route for calendar data
Route::get('/test-calendar-data', function () {
    $teacher = \App\Models\User::where('role_id', 3)->first();
    
    if (!$teacher) {
        return response()->json(['error' => 'No teacher found']);
    }
    
    $allEvents = \App\Models\TeacherAvailability::where('teacher_id', $teacher->id)->get();
    $newFormatEvents = \App\Models\TeacherAvailability::where('teacher_id', $teacher->id)
        ->whereNotNull('date')
        ->whereNotNull('from_time')
        ->whereNotNull('to_time')
        ->get();
    
    return response()->json([
        'teacher_id' => $teacher->id,
        'all_events_count' => $allEvents->count(),
        'new_format_events_count' => $newFormatEvents->count(),
        'all_events' => $allEvents->map(function($event) {
            return [
                'id' => $event->id,
                'date' => $event->date,
                'from_time' => $event->from_time,
                'to_time' => $event->to_time,
                'starts_at' => $event->starts_at,
                'ends_at' => $event->ends_at,
            ];
        }),
        'new_format_events' => $newFormatEvents->map(function($event) {
            return [
                'id' => $event->id,
                'date' => $event->date,
                'from_time' => $event->from_time,
                'to_time' => $event->to_time,
            ];
        })
    ]);
});

// Delete availability route
Route::delete('/teacher/availability/{id}', function ($id) {
    $availability = \App\Models\TeacherAvailability::find($id);
    
    if (!$availability) {
        return response()->json(['success' => false, 'message' => 'الحدث غير موجود']);
    }
    
    // Check if the user owns this availability
    if ($availability->teacher_id != \Illuminate\Support\Facades\Auth::id()) {
        return response()->json(['success' => false, 'message' => 'ليس لديك صلاحية لحذف هذا الحدث']);
    }
    
    $availability->delete();
    
    return response()->json(['success' => true, 'message' => 'تم حذف الحدث بنجاح']);
})->middleware('auth');