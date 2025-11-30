<?php

namespace App\Http\Controllers\Welcome;

use App\Http\Controllers\Controller;

class WelcomeController extends Controller
{
    public function getWelcome($slug,$userId=null){
        dd('this course slug '.$slug .' have user '.$userId);
    }
}
