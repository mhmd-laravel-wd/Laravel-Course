<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

use function Symfony\Component\Clock\now;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $names): Response
    {
        $permissions = explode('|', $names);
        $user = User::find(Auth::id());
        if (!$user) {
            return response()->json([
                'data' => null,
                'status' => 'error',
                'code' => 401,
                'message' => 'الرجاء تسجيل الدخول ',
            ], 401);
        }
        foreach ($permissions as $permission) {
            if ($user->role->hasPermissionTo($permission)) {
                return $next($request);
            }
        }

        return response()->json([
            'data' => null,
            'status' => 'error',
            'code' => 403,
            'message' => 'ليس لديك هذه الصلاحية',
        ], 403);
    }
}
