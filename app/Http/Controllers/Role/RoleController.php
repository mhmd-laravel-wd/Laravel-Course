<?php

namespace App\Http\Controllers\Role;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckPermission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(CheckPermission::class . ':read_post', ['only' => ['show']]);
    }


    public function store(Request $request)
    {
        try {

            //toDO Validation Task

            /**
             * name_ar     = مستخدم اعلى
             * name_en     = Super User
             * name        = (super_user)
             * can_delete  = true
             * guard_name  = <web>
             * permissions = [1,4,6,2,7,9,23,12]
             */

            // $data = $request->validated();
            $data = $request->all();

            $role = Role::create([
                'name' => $this->str_name($data['name_en']),
                'name_ar' => $data['name_ar'],
                'name_en' => $data['name_en'],
                'can_delete' => $data['can_delete'],
                'guard_name' => 'web'
            ]);
            $role->syncPermissions($data['permissions']);
            $role->load(['permissions']);

            return $this->successResponse($role, 201, 'تم إنشاء الدور');
        } catch (Exception $e) {

            Log::error("RolesController@store", [
                "File" => $e->getFile(),
                "Line" => $e->getLine(),
                "Message" => $e->getMessage()
            ]);
            return $this->errorResponse([], 400, 'فشل في انشاء الدور');
        }
    }

    public function index()
    {

        $roles = Role::with('permissions')->get();
        return $this->successResponse($roles, 200, 'تم جلب جميع الادوار');
    }


    public function show($id)
    {
        $role = Role::find($id);
        if (!$role) {
            return $this->errorResponse([], 404, 'الدور غير موجود');
        }
        $role->load(['permissions']);

        return $this->successResponse($role, 200, 'تم جلب الدور');
    }


    public function edit(Request $request, int $id)
    {
        try {

            //toDO Validation Task

            // $request->validated();
            $data = $request->only(['name_ar', 'name_en', 'can_delete']);
            $role = Role::find($id);

            if (!$role) {
                return $this->errorResponse([], 404, 'الدور غير موجود');
            }
            if ($role->name == 'super_admin') {
                return $this->errorResponse([], 400, 'المشرف الاعلى لا يمكن تعديله');
            }
            if ($role->name == 'default' && $request->has('can_delete') && $request->can_delete == true) {
                return $this->errorResponse([], 400, 'الدور الافتراضي لا يمكن تعديل خاصية حذفه');
            }
            $role->update($data);
            if ($request->has('permissions')) {
                $role->syncPermissions($request['permissions']);
            }
            $role->load(['permissions']);
            return $this->successResponse($role, 201, 'تم تعديل الدور');
        } catch (Exception $e) {

            Log::error("RolesController@edit", [
                "File" => $e->getFile(),
                "Line" => $e->getLine(),
                "Message" => $e->getMessage()
            ]);
            return $this->errorResponse([], 400, 'فشل في تعديل الدور');
        }
    }


    public function destroy($id)
    {
        $role = Role::find($id);
        // $role = Role::where('id',$id)->first();
        if (!$role) {
            return $this->errorResponse([], 404, 'الدور غير موجود');
        }
        if (!$role->can_delete) {
            return $this->errorResponse([], 400, 'هذا الدور لا يمكن حذفه');
        }
        $users = User::where([
            'role_id' => $role->id
        ])->get();
        $defaultRole = Role::where([
            'name' => 'default'
        ])->first();
        if (!$defaultRole) {
            return $this->errorResponse([], 404, 'الدور الافتراضي غير موجود');
        }
        foreach ($users as $user) {
            $user->role_id = $defaultRole->id;
            $user->save();
        }
        $role->delete();
        return $this->successResponse(null, 200, 'تم حذف  الدور');
    }




    /**Hepler Functions */
    /**
     * Summary of str_name
     * @return void
     */
    private function str_name(string $name): string
    {
        // Super User
        // super user
        $name = strtolower($name);

        // super user
        // super_user
        $name = str_replace(' ', '_', $name);
        return $name;
    }
}
