<?php

namespace App\Traits;

trait ApiResponse
{
    public function success($data = null, $message = '', $code = 200)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    //error response
    public function error($data = null, $message = 'No results', $code = 200)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }
}
