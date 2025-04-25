<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * The constructor.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    protected function response($data = [], $message = "Success", $statusCode = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }
}
