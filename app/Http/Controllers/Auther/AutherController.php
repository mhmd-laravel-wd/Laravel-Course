<?php

namespace App\Http\Controllers\Auther;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auther\CreateAutherRequest;

class AutherController extends Controller
{
    public function getAll()
    {

        return $this->successResponse([],200,'تم جلب البيانات');
        // return $this->errorResponse([],400,'فسل في جلب البيانات');
    }
    public function getOne(int $id)
    {
        dd('you get one auther that has id ' . $id);
    }
    public function create(CreateAutherRequest $request)
    {

        return  response()->json($request->all(), 200);
    }
    public function edit(Request $request, int $id)
    {
        dd('you edit auther that has id ' . $id);
        dd($request->all());
    }
    public function delete(int $id)
    {
        dd('you delete auther that has id ' . $id);
    }





}
