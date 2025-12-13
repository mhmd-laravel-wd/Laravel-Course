<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\SendResetPasswordJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where(['email' => $request->email])->first();
        if (!$user) {
            return $this->errorResponse(null, 400, 'بيانات تسجيل الدخول خاطئة');
        }
        if (!Hash::check($request->password, $user->password)) {
            return $this->errorResponse(null, 400, 'بيانات تسجيل الدخول خاطئة');
        }
        $user->tokens()->delete();
        $token  = $user->createToken($user->name . "-laravel@course")->plainTextToken;
        return $this->successResponse(['user' => $user, 'token' => $token], 201, "تم تسجبل الدخول بنجاح");
    }


    public function logout()
    {
        $user = User::find(Auth::id());
        $user->tokens()->delete();
        return $this->successResponse(null, 201, "تم تسجيل الخروج بنجاح");
    }


  public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|exists:users,email',
        ]);

        SendResetPasswordJob::dispatch($request->email);

        return $this->successResponse(null, 201, "تم ارسال كود استعادة كلمة المرور الى بريدك الالكتروني");

    }

}
