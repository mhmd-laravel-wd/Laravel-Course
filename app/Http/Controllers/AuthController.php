<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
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

        $token  = $user->createToken($user->name . "-laravel@course")->plainTextToken;
        return $this->successResponse(['user' => $user, 'token' => $token], 201, "تم تسجبل الدخول بنجاح");
    }
}
