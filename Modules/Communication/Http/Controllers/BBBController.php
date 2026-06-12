<?php

namespace Modules\Communication\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\LoginToken;
use App\Models\TeacherGroup;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use JoisarJignesh\Bigbluebutton\Facades\Bigbluebutton;
use SimpleXMLElement;

class BBBController extends Controller
{
    public function handleEnd(Request $request)
    {
        $meetingID = $request->input('meetingID');
        $lesson = TeacherGroup::where('meeting_id', $meetingID)
            ->first()?->update([
                'status'   => 'completed',
            ]);
        // dd($meetingID, 1213, $lesson);
        return response('OK', 200);
    }

    public function bbbLink($meetingId, $user_id, $loginToken = null)
    {

        if ($loginToken) {
            $hashedToken = hash('sha256', $loginToken);
            $loginToken = LoginToken::active()->where('token', $hashedToken)->first();

            if (!$loginToken) {
                return abort(403);
            }

            $user = User::where('id', $loginToken->user_id)->first();

            if ($user) {
                Auth::login($user, true);
                $loginToken->update([
                    'used_at' => now(),
                ]);
            }
        }

        if (!Auth::check()) {
            return redirect('/');
        }


        $meeting = TeacherGroup::where('meeting_id', $meetingId)->first();

        if ($meeting->status == 'completed') {
            return redirect('/');
        }

        if (!$meeting) {
            return redirect('/');
        }

        if (is_array($meeting->title)) {
            $meetingName = $meeting->title[app()->getLocale()]
                ?? $meeting->title['en']
                ?? $meeting->title['ar']
                ?? 'Meeting';
        } else {
            $meetingName = $meeting->title ?? 'Meeting';
        }

        if ($meeting) {
            $user = User::select('id', 'name', 'role_id')->where('id', auth()->user()->id)->first();

            if ($user->role_id == 3 && $meeting->teacher_id == auth()->user()->id) {

                $moderator_pw = 'moderator' . $user_id;
                $attendee_pw = 'user' . $user_id;
                if (!Bigbluebutton::isMeetingRunning(['meetingID' => $meeting->meeting_id])) {
                    $bbbMeeting = Bigbluebutton::create([
                        'meetingID'         => $meeting->meeting_id,
                        'meetingName'       => $meetingName,
                        'moderatorPW'       => $moderator_pw,
                        'attendeePW'        => $attendee_pw,
                        'duration'          => $meeting->duration_minutes + 15,
                        'maxParticipants'   => $meeting->type == 'private' ? 2 : $meeting->max_students,
                        'welcomeMessage'    => '', //$meeting->welcome_message ?? '',
                        'record' => 'true', //$meeting->allow_record ? 'true' : 'false',
                        'allowStartStopRecording' => 'true', //$meeting->allow_record ? 'true' : 'false',
                        //'autoStartRecording' => $meeting->allow_record ? 'true' : 'false',
                        'endCallbackUrl' => route('bbb.callback.end', [
                            'meetingID' => $meeting->meeting_id
                        ]),
                        // 'logoutUrl' => route('bbb.callback.end', [
                        //     'meetingID' => $meeting->meeting_id
                        // ]),
                    ]);
                }
                // /////////////////////////////////////////////////////////////////////
                $chk = $this->isUserInMeeting($meetingId, $user);
                $data = $chk->getData(true);
                // dd($data);
                if (isset($data['inside']) && $data['inside']) {
                    return redirect()->route('not_found', ['userExistINMeeting' => 1]);
                };

                //////////////////////////////////////////////////////////////////////////

                $meeting->update([
                    'status' => 'in_progress'
                ]);

                $joinUrl = Bigbluebutton::join([
                    'meetingID'  => $meeting->meeting_id,
                    'userName'   => $user->name,
                    'password'   => $moderator_pw,
                    'redirect'   => true,
                ]);

                return redirect($joinUrl);
            } elseif ($user->role_id == 4 || $user->role_id == 5) {


                if (!Bigbluebutton::isMeetingRunning(['meetingID' => $meeting->meeting_id])) {
                    return redirect()->route('not_found', ['meettingNOTfound' => 1]);
                }

                $attendee_pw = 'user' . $user_id; // password for student 'user'.teacherid
                $meeting = TeacherGroup::where('meeting_id', $meetingId)->firstOrFail();
                /***************************************************************** */
                $enrollments_users = Enrollment::where(['group_id' => $meeting->id, 'teacher_id' => $meeting->teacher_id])
                    ->pluck('student_id')->toArray();
                if (!in_array($user->id, $enrollments_users)) {
                    return redirect()->route('not_found', ['userNotEnrolled' => 1]);
                };

                /***************************************************************** */
                $chk = $this->isUserInMeeting($meetingId, $user);
                $data = $chk->getData(true);
                // dd($data);
                if (isset($data['inside']) && $data['inside']) {
                    return redirect()->route('not_found', ['userExistINMeeting' => 1]);
                };

                if (isset($data['count']) && $data['count'] > ($meeting->type == 'private' ? 2 : $meeting->max_students + 1)) {
                    return redirect()->route('not_found', ['maxStudents' => 1]);
                };
                /*************************************************************************/

                $joinUrl = Bigbluebutton::join([
                    'meetingID'  => $meeting->meeting_id,
                    'userName'   => $user->name,
                    'password'   => $attendee_pw,
                    'redirect'   => true,
                ]);

                // dd($joinUrl);
                $response = Http::get($joinUrl);
                //dd($response);

                if (str_starts_with($response->body(), '<?xml')) {

                    $xml = simplexml_load_string($response->body());

                    if (
                        $xml->returncode == 'FAILED' //&& $xml->messageKey == 'notFound'
                    ) {

                        return redirect()->route('bbbErrorLink')
                            ->with([
                                'error_title' => __('ms_lang.meeting_not_found'),
                                'error_body' => __('ms_lang.meeting_not_found_details'),
                            ]);
                    }

                    return redirect($joinUrl);
                }

                return redirect($joinUrl);
            } else {

                return redirect()->route('bbbErrorLink')
                    ->with([
                        'error_title' => __('ms_lang.meeting_unauth'),
                        'error_body' => __('ms_lang.meeting_unauth_details'),
                    ]);
            }
        } else {
            return redirect()->route('bbbErrorLink')
                ->with([
                    'error_title' => __('ms_lang.error_data'),
                    'error_body' => __('ms_lang.error_data_details'),
                ]);
        }
    }

    public function getRecordings($meeting_id)
    {


        $bbbBaseUrl = env('BBB_SERVER_BASE_URL', 'https://test-install.blindsidenetworks.com/bigbluebutton/');
        $bbbSecret = env('BBB_SECURITY_SALT', '8cd8ef52e8e101574e400365b55e11a6');


        $lesson = TeacherGroup::where('meeting_id', $meeting_id)->firstOrFail();

        //dd($lesson);
        $query = http_build_query([
            'meetingID' => $meeting_id,
        ]);

        $checksum = sha1('getRecordings' . $query . $bbbSecret);
        $url = "{$bbbBaseUrl}api/getRecordings?$query&checksum=$checksum";

        $response = Http::get($url);

        if ($response->failed()) {
            return view('communication::recordings.index')->withErrors('Failed to retrieve recordings from BigBlueButton. Please try again later.');
        }

        try {
            $xml = new \SimpleXMLElement($response->body());

            if ((string) $xml->returncode !== 'SUCCESS') {
                $errorMessage = (string) $xml->message ?? 'Unknown error from BigBlueButton API.';
                return view('communication::recordings.index')->withErrors('BigBlueButton API error: ' . $errorMessage);
            }

            $recordings = [];

            if (isset($xml->recordings) && $xml->recordings->count() > 0) {
                foreach ($xml->recordings->recording as $rec) {
                    $recordingUrl = null;
                    $recordingId = (string) $rec->recordID;
                    $duration = null;
                    $size = isset($rec->size) ? (int) $rec->size : null;
                    $startTime = isset($rec->startTime) ? date('Y-m-d H:i:s', ((int) $rec->startTime) / 1000) : null;
                    $endTime = isset($rec->endTime) ? date('Y-m-d H:i:s', ((int) $rec->endTime) / 1000) : null;


                    if (isset($rec->playback->format)) {
                        foreach ($rec->playback->format as $format) {
                            if ((string) $format->type === 'presentation' && isset($format->url)) {
                                $recordingUrl = (string) $format->url;
                                break;
                            }
                        }
                    }

                    if (!$recordingUrl && isset($rec->playback->format[0]->url)) {
                        $recordingUrl = (string) $rec->playback->format[0]->url;
                    }

                    if (isset($rec->length) && (int)$rec->length > 0) {
                        $minutes = floor((int)$rec->length / 60);
                        $seconds = (int)$rec->length % 60;
                        $duration = sprintf('%02d:%02d', $minutes, $seconds);
                    }


                    $recordings[] = [
                        'recordID' => $recordingId,
                        'name' => (string) $rec->name,
                        'url' => $recordingUrl,
                        'duration' => $duration,
                        'size' => $size,
                        'startTime' => $startTime,
                        'endTime' => $endTime,
                    ];

                    //dd($recordings);
                }
            }

            return view('communication::recordings.index', compact('recordings', 'lesson'));
        } catch (\Exception $e) {
            return view('communication::recordings.index')->withErrors('An error occurred while processing BigBlueButton recordings. Invalid data or no recordings found.');
        }
    }

    public function deleteRecording(Request $request)
    {
        $recordID = $request->input('recordID');
        if (empty($recordID)) {
            return back()->withErrors('No recording ID provided for deletion.');
        }

        $bbbBaseUrl = env('BBB_SERVER_BASE_URL', 'https://test-install.blindsidenetworks.com/bigbluebutton/');
        $bbbSecret = env('BBB_SECURITY_SALT', '8cd8ef52e8e101574e400365b55e11a6');

        $query = http_build_query([
            'recordID' => $recordID,
        ]);

        $checksum = sha1('deleteRecordings' . $query . $bbbSecret);
        $url = "{$bbbBaseUrl}api/deleteRecordings?$query&checksum=$checksum";

        $response = Http::get($url);
        //dd($response);
        if ($response->failed()) {
            return back()->withErrors('Failed to send delete request to BigBlueButton.');
        }

        try {
            $xml = new \SimpleXMLElement($response->body());

            if ((string) $xml->returncode === 'SUCCESS' && (string) $xml->deleted === 'true') {
                return back()->with('success', 'Recording deleted successfully.');
            } else {
                $errorMessage = (string) $xml->message ?? 'Failed to delete recording: Unknown error from BigBlueButton.';
                return back()->withErrors($errorMessage);
            }
        } catch (\Exception $e) {
            return back()->withErrors('An error occurred while processing the delete response.');
        }
    }


    public function isUserInMeeting($meeting_id, $user)
    {
        $userName = $user->name;
        $bbbBaseUrl = rtrim(env('BBB_SERVER_BASE_URL', 'https://meet.talamizarena.com/bigbluebutton/'), '/');
        $bbbSecret  = env('BBB_SECURITY_SALT', 'yoursecret');

        // Build query string
        $query = http_build_query([
            'meetingID' => $meeting_id,
        ]);

        // Generate checksum
        $checksum = sha1('getMeetingInfo' . $query . $bbbSecret);

        // Final URL
        $url = "{$bbbBaseUrl}/api/getMeetingInfo?{$query}&checksum={$checksum}";

        try {
            $response = Http::timeout(10)->get($url);

            if ($response->failed()) {
                return response()->json(['error' => 'Failed to connect to BBB server'], 500);
            }

            $xml = @simplexml_load_string($response->body());

            if (!$xml || (string)$xml->returncode !== 'SUCCESS') {
                return response()->json(['error' => 'Meeting not running or invalid response'], 404);
            }

            $isInside = false;

            $attendees = $xml->attendees->attendee ?? [];

            foreach ($attendees as $attendee) {
                $fullName = strtolower(trim((string)$attendee->fullName));
                if ($fullName === strtolower(trim($userName))) {
                    $isInside = true;
                    break;
                }
            }

            return response()->json([
                'meetingID' => $meeting_id,
                'user'      => $userName,
                'inside'    => $isInside,
                'count'     => (int)($xml->participantCount ?? 0),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Exception: ' . $e->getMessage(),
            ], 500);
        }
    }
}
