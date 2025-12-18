<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Access\Gate;

trait Autherization
{

    public function autherization(string $abilities, $model)
    {

        $user = Auth::user();

        if (method_exists($this->gate(), 'forUser')) {
            $gate = $this->gate()->forUser($user);
            if ($gate->check($abilities, $model)) {
                return [true, null, 200, 'يمنح للمستخدم الوصول الى هذه البيانات'];
            }
            return [false, null, 403, 'ليس لديك صلاحية وصول للبيانات'];
        }

        return [false, null, 403, 'بوابة الصلاحيات غير متوفرة'];
    }

    protected function gate()
    {
        return app(Gate::class);
    }
}
