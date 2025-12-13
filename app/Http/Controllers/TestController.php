<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class TestController extends Controller
{


    public function test()
    {

        return $this->successResponse(null, 200, "true");
    }
}
