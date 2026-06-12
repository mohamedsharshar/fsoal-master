<?php

// 1. Create a service to handle BBB API calls
// app/Services/BigBlueButtonService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BigBlueButtonService
{
    private $bbbBaseUrl;
    private $bbbSecret;

    public function __construct()
    {
        $this->bbbBaseUrl = rtrim(config('bigbluebutton.server_url', env('BBB_SERVER_URL')), '/');
        $this->bbbSecret = config('bigbluebutton.secret', env('BBB_SECRET'));
    }

    public function getRecordings($meetingId = null)
    {
        $query = [];
        if ($meetingId) {
            $query['meetingID'] = $meetingId;
        }

        $queryString = http_build_query($query);
        $checksum = sha1('getRecordings' . $queryString . $this->bbbSecret);
        $url = "{$this->bbbBaseUrl}/api/getRecordings?{$queryString}&checksum={$checksum}";

        try {
            $response = Http::timeout(30)->get($url);

            if ($response->failed()) {
                Log::error('BBB API failed', ['url' => $url, 'status' => $response->status()]);
                return collect();
            }

            $xml = new \SimpleXMLElement($response->body());
            
            if ((string) $xml->returncode !== 'SUCCESS') {
                Log::warning('BBB API returned error', ['response' => $response->body()]);
                return collect();
            }

            return $this->parseRecordings($xml);

        } catch (\Exception $e) {
            Log::error('Error fetching BBB recordings', ['error' => $e->getMessage()]);
            return collect();
        }
    }

    private function parseRecordings($xml)
    {
        $recordings = collect();

        if (!isset($xml->recordings->recording)) {
            return $recordings;
        }

        foreach ($xml->recordings->recording as $rec) {
            $recordings->push([
                'id' => (string) $rec->recordID, // Use recordID as unique identifier
                'recording_id' => (string) $rec->recordID,
                'meeting_id' => (string) $rec->meetingID,
                'name' => (string) $rec->name,
                'url' => (string) $rec->playback->format->url ?? null,
                'start_time' => isset($rec->startTime) ? 
                    Carbon::createFromTimestampMs((int) $rec->startTime) : null,
                'end_time' => isset($rec->endTime) ? 
                    Carbon::createFromTimestampMs((int) $rec->endTime) : null,
                'participants' => (int) $rec->participants ?? 0,
                'duration' => $this->calculateDuration($rec),
                'size' => $this->formatSize($rec),
                'state' => (string) $rec->state ?? 'available',
                'published' => (string) $rec->published === 'true',
                'raw_data' => json_decode(json_encode($rec), true)
            ]);
        }

        return $recordings;
    }

    private function calculateDuration($rec)
    {
        if (isset($rec->startTime) && isset($rec->endTime)) {
            $start = Carbon::createFromTimestampMs((int) $rec->startTime);
            $end = Carbon::createFromTimestampMs((int) $rec->endTime);
            return $start->diffInMinutes($end);
        }
        return null;
    }

    private function formatSize($rec)
    {
        if (!isset($rec->size)) return 'N/A';
        
        $bytes = (int) $rec->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes >= 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function deleteRecording($recordingId)
    {
        $query = http_build_query(['recordID' => $recordingId]);
        $checksum = sha1('deleteRecordings' . $query . $this->bbbSecret);
        $url = "{$this->bbbBaseUrl}/api/deleteRecordings?{$query}&checksum={$checksum}";

        try {
            $response = Http::timeout(30)->get($url);
            $xml = new \SimpleXMLElement($response->body());
            
            return (string) $xml->returncode === 'SUCCESS';
        } catch (\Exception $e) {
            Log::error('Error deleting BBB recording', ['error' => $e->getMessage()]);
            return false;
        }
    }
}