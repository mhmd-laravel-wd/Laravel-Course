<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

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
        foreach ($permissions as $permission) {
            if(!$user->role->hasPermissionTo($permission)){
                
            }
        }
        return $next($request);
    }
}
