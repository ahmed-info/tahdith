<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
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
            'title' => 'required|string|max:12|min:2'
        ];
    }

    public function messages(): array
{
    return [
        'title.required' => 'اسم القسم الرئيسي مطلوب',
        'title.max' => 'اسم القسم الرئيسي يجب ان لا يزيد عن 12 حرف',
        'title.min' => 'اسم القسم الرئيسي يجب ان لا يقل عن 2 حروف',
        'title.string' => 'اسم القسم يجب أن يكون نصياً',
    ];
}
}
