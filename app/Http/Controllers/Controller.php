<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    protected function response($data = null, int $status = 200, array $headers = [])
    {
        return response()->json([
            'success' => true,
            'data' => $data,
        ], $status, $headers);
    }

    public function success( string $message,$data = null)
    {
        return response()->json([
            'success' => true,
            'status' => 'success',
            'message' => $message ?? 'operation succeeded',
            'data' => $data

        ]);

    }

    public function error( string $message, $data = null )
    {
        return response()->json([
            'success' => false,
            'status' => 'error',
            'message' => $message ?? 'error occured',
            'data' => $data

        ], 400);

    }
}
