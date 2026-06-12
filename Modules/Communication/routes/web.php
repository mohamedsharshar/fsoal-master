<?php

use Illuminate\Support\Facades\Route;
use Modules\Communication\Http\Controllers\CommunicationController;
use Modules\Communication\Http\Controllers\BBBController;
use Modules\Userauth\Http\Controllers\UserauthController;

use JoisarJignesh\Bigbluebutton\Facades\Bigbluebutton;


Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('communications', CommunicationController::class)->names('communication');
});


Route::get('bbb/callback/end', [BBBController::class, 'handleEnd'])
    ->name('bbb.callback.end');


Route::get('communication/bbb-links/{meeting_id}/{user_id}/{loginToken?}', [BBBController::class, 'bbbLink'])->name('bbbLink');


Route::get('/bbb-error', function () {
    return view('communication::errors.bbb-errors');
})->name('bbbErrorLink');




Route::get('/recordings/{meeting_id}', [BBBController::class, 'getRecordings']);
Route::post('/delete-recordings', [BBBController::class, 'deleteRecording'])->name('deleteRecord');
Route::get('/download-recording/{recordID}', [BBBController::class, 'downloadRecording'])->name('recordings.download');




// Route::delete('/recordings/delete', [BBBController::class, 'delete'])
//     ->name('recordings.delete');




Route::get('/test1', function () {
    //dd(1);

    $lesson = \App\Models\Lesson::find(1);
    dd([
        'start_time' => $lesson->start_time,
        'end_time'   => $lesson->end_time,
        'now'        => now(),
        'status'     => $lesson->status,
    ]);

    $bbb =  Bigbluebutton();
    // $response = Bigbluebutton::getMeetingInfo([
    //     'meetingID' => 'dsss',
    //     'password' => '223'
    // ]);

    //dd($response);
    //  $info = Bigbluebutton::server('server1');
    //  $live = Bigbluebutton::all();

    //     dd($live);

    $d = Bigbluebutton::isMeetingRunning([
        'meetingID' => 'omda',
    ]);
    //  $meetings = Bigbluebutton::all();
    dd($d);
        // $live = Bigbluebutton::all();
        // dd($live);
        // dd($d);

        //dd(Bigbluebutton::isConnect());
    ;
    //  $response = $bbb->all();
    //dd($response);

    $recordings = Bigbluebutton::getRecordings([
        'meetingID' => 'bbb1752120479-fmWMSQrk4t',
    ]);
    dd($recordings);
    if ($bbb->isConnect()) {
        echo "✅ تم الاتصال بنجاح!";
        $methods = get_class_methods($bbb);

        echo "<pre>";
        print_r($methods);
        echo "</pre>";
    } else {
        echo "❌ فشل الاتصال";
    }
});
