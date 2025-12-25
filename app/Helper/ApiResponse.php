<?php

namespace App\Helper;

class ApiResponse
{
    public static function sendResponse($statusCode = 200, $message = [], $data=[])
    {
        $response = [
            'status' => $statusCode,
            'message' => $message,
            'data' => $data,
        ];
        return response()->json($response, $statusCode);
    }
}