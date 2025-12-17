<?php

namespace App\Http\Controllers;

use App\Models\Table1;
use App\Models\Table2;
use App\Http\Controllers\Controller;

class TestController extends Controller
{


    public function test()
    {
        $data = Table2::with(['table1s'])->get();
        return $this->successResponse($data, 200, "true");
    }
}
