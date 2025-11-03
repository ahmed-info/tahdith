<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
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
        $rules = [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // 5MB
            'video' => 'nullable|mimes:mp4,avi,mov,webm|max:102400' ,// 100MB,
            'section_id' => 'required|exists:sections,id',
            'remove_image' => 'nullable|boolean',
            'remove_video' => 'nullable|boolean',
        ];
        if ($this->hasFile('media')) {
        $rules['media'] .= '|mimes:jpg,jpeg,png,webp,mp4,mov,avi';
    }

        return $rules;
    }
    public function messages(): array
    {
         return [
            'title.required' => 'حقل العنوان مطلوب.',
            'content.required' => 'حقل المحتوى مطلوب.',
            'image.image' => 'يجب أن يكون الملف المرفوع صورة.',
            'image.mimes' => 'صورة يجب أن تكون من نوع: jpeg, png, jpg, webp.',
            'image.max' => 'صورة يجب ألا تتجاوز حجمها 5MB.',
            'video.mimetype' => 'فيديو يجب أن يكون من نوع: mp4, avi, mov, webm.',
            'video.max' => 'فيديو يجب ألا يتجاوز حجمه 50MB.',
            'section_id.required' => 'حقل القسم مطلوب.',
            'section_id.exists' => 'القسم المحدد غير موجود.',
    ];
    }
}
