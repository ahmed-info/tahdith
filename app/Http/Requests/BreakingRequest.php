<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BreakingRequest extends FormRequest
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
             'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'link' => 'nullable|url',
            'priority' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
            'is_active' => 'boolean'
        ];
    }

    public function messages(): array
    {
         return [
            'title.required' => 'حقل العنوان مطلوب.',
            'title.string' => 'يجب أن يكون العنوان نصًا.',
            'title.max' => 'لا يمكن أن يتجاوز العنوان 255 حرفًا.',
            'content.string' => 'يجب أن يكون المحتوى نصًا.',
            'link.url' => 'يجب أن يكون الرابط عنوان URL صالحًا.',
            'priority.integer' => 'يجب أن تكون الأولوية رقمًا صحيحًا.',
            'priority.min' => 'يجب ألا تقل قيمة الأولوية عن 0.',
            'expires_at.date' => 'يجب أن يكون تاريخ الانتهاء تاريخًا صالحًا.',
            'is_active.boolean' => 'يجب أن تكون حالة النشر إما مفعلة أو غير مفعلة.'
    ];
    }
}
