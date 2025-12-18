<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller  as BaseController;

abstract class Controller extends BaseController
{
    protected function successResponse($data, $code, $message)
    {
        return response()->json([
            'data' => $data,
            'status' => 'success',
            'code' => $code,
            'message' => $message,
        ], $code);
    }


    protected function errorResponse($data, $code, $message)
    {
        return response()->json([
            'data' => $data,
            'status' => 'error',
            'code' => $code,
            'message' => $message,
        ], $code);
    }
}
