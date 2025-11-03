<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdRequest extends FormRequest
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
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', // 10MB
            'video' => 'nullable|mimes:mp4,MP4,avi,mov,webm|max:204800', // 200MB
            'youtube_url' => 'nullable|url',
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
            'image.image' => 'يجب أن يكون الملف المرفوع صورة.',
            'image.mimes' => 'صورة يجب أن تكون من نوع: jpeg, png, jpg, webp.',
            'image.max' => 'صورة يجب ألا تتجاوز حجمها 10MB.',
            'video.mimetype' => 'فيديو يجب أن يكون من نوع: mp4, avi, mov, webm.',
            'video.max' => 'فيديو يجب ألا يتجاوز حجمه 200MB.',
            'youtube_url.url' => 'رابط يوتيوب غير صالح.',
    ];
    }
}
