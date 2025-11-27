<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AwadController extends Controller
{

    public function awad()
    {
        $array = ["awad", "ziad", "omran","hesham"];
        dd($array);
    }

    public function requestWithgggData(Request $r)
    {
        $message = $r->age > 18 ? "can inter to the system" : "this user smooler than 18";
        $data = $r->all();
        $data['message'] = $message;
        dd($data);
    }


     public function newfunction(Request $r)
    {
        $message = $r->age > 18 ? "can inter to the system" : "this user smooler than 18";
        $data = $r->all();
        $data['message'] = $message;
        dd($data);
    }

}


