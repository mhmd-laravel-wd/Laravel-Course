<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Jobs\SendResetPasswordJob;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Jobs\SendVerificationEmailJob;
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

        if(!$user->email_verified_at){
            return $this->errorResponse(null, 400,'الرجاء عمل تحقق من الايميل');
        }
        $user->tokens()->delete();
        $token  = $user->createToken($user->name . "-laravel@course")->plainTextToken;
        $user->load(['role.permissions']);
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

    public function doResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|exists:users,email',
            'code' => 'required|string',
            'password' => 'required|string',
        ]);

        $code = DB::table('reset_email_password')->where([
            'email' => $request->email,
            'code' => $request->code
        ])->first();


        if (!$code) {
            return $this->errorResponse([], 404, 'هذا الكود غير موجود');
        }

        if ($code->expire_at < now()) {
            return $this->errorResponse([], 404, 'انتهت صلاحية هذه الكود');
        }

        $user = User::where('email', $request->email)->first();
        $user->password = $request->password;
        $user->save();
        DB::table('reset_email_password')->where([
            'email' => $request->email,
            'code' => $request->code
        ])->delete();

        return $this->successResponse([], 201, 'تم تغيير كلمة المرور بنجاح');
    }



     public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|exists:users,email',
        ]);

        SendVerificationEmailJob::dispatch($request->email);

        return $this->successResponse(null, 201, "تم ارسال كود تخقق الايميل الى بريدك الالكتروني");
    }



    public function doVerifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|exists:users,email',
            'code' => 'required|string',
        ]);

        $code = DB::table('verify_email')->where([
            'email' => $request->email,
            'code' => $request->code
        ])->first();


        if (!$code) {
            return $this->errorResponse([], 404, 'هذا الكود غير موجود');
        }

        if ($code->expire_at < now()) {
            return $this->errorResponse([], 404, 'انتهت صلاحية هذه الكود');
        }

        $user = User::where('email', $request->email)->first();
        $user->email_verified_at = now();
        $user->save();
        DB::table('verify_email')->where([
            'email' => $request->email,
            'code' => $request->code
        ])->delete();

        return $this->successResponse([], 201, 'تم التحقق من ايميلك بنجاح');
    }
}
