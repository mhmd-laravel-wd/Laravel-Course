<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Table1;
use App\Models\Table2;
use Illuminate\Http\Request;
// use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckPermission;

class TestController extends Controller
{

    public function __construct()
    {
        // $this->middleware(CheckPermission::class.':create_post',['only'=>['test']]);
    }

    public function test()
    {
        $data = 'omran|awad|zead';
        $array = explode('|',$data);
        return $this->successResponse($array, 200, "true");
    }

    public function assingRole(Request $request)
    {
        $user = User::find($request->user_id);
        $role = Role::find($request->role_id);
        //if not user return error
        //if not role return error

        $user->assignRole($role->name);
        $user->role_id = $role->id;
        $user->save();
        $user->load(['role.permissions']);
        return $this->successResponse($user, 200, "true");
    }
}
