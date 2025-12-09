<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class PostEditRequest extends FormRequest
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
        return [
            "video_type" => [
                'required_with:video',
                Rule::in(config('post_enum.video_type'))
            ],

            "video" => [
                'required_with:video_type',
                // شرط لو كان الفيديو من نوع local
                $this->video_type === 'local' ? 'file' : 'string',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            "video_type.required_with" => "نوع الفيديو مطلوب عند رفع ملف فيديو.",
            "video_type.in"            => "نوع الفيديو غير صحيح.",

            "video.required_with"      => "يجب إدخال الفيديو عند تحديد نوع الفيديو.",
            "video.file"               => "يجب أن يكون الفيديو ملفاً صالحاً للرفع.",
            "video.string"             => "يجب أن يكون رابط الفيديو نصّاً صحيحاً.",
        ];
    }
}
