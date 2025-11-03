<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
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
        return
            ['title' => 'required|max:12', 'description' => 'nullable|max:255'];
    }

     public function messages(): array
    {
        return [
            'title.required' => 'اسم القسم الرئيسي مطلوب',
            'title.max' => 'اسم القسم الرئيسي يجب ان لا يزيد عن 12 حرف',
            'description.max' => 'وصف القسم يجب ان لا يزيد عن 255 حرف',
        ];
    }
}
