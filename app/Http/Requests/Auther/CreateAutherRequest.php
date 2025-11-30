<?php

namespace App\Http\Requests\Auther;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateAutherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $array = ['mhamawad@ss.ss', 'mhamawad@dd.dd', 'mhamawad@rr.rr'];
        return [
            'name' => ['required', 'string', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'email', Rule::in($array)],
            'date' => ['required', 'date_format:Y-m-d', 'after:1995-01-01'],
        ];
    }

    public function messages()
    {
        $array = ['awad@ss.ss', 'awad@dd.dd', 'awad@rr.rr'];

        return [
            // name
            'name.required' => 'الاسم مطلوب',
            'name.string'   => 'الاسم يجب أن يكون نصيًا',
            'name.regex'    => 'الاسم يجب أن يحتوي على أحرف ومسافات فقط',

            // email
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email'    => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.in' => 'الايميل يجب أن يكون من القيم المقبولة: ' . implode(', ', $array),

            // date
            'date.required'     => 'التاريخ مطلوب',
            'date.date_format' => 'صيغة التاريخ يجب أن تكون YYYY-MM-DD',
            'date.after'       => 'التاريخ يجب أن يكون بعد 1995-01-01'
        ];
    }
}
