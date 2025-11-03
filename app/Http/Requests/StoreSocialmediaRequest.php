<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSocialmediaRequest extends FormRequest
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
            'facebook' => 'nullable|string|url|starts_with:https://www.facebook.com',
            'x' => 'nullable|string|url|starts_with:https://x.com',
            'instagram' => 'nullable|string|url|starts_with:https://www.instagram.com',
            'telegram' => 'nullable|string|url|starts_with:https://t.me',
            'tiktok' => 'nullable|string|url|starts_with:https://www.tiktok.com',
            'whatsapp' => 'nullable|string|min:11|max:11|starts_with:07',
            'youtube' => 'nullable|string|url|starts_with:https://www.youtube.com',
            'email' => 'nullable|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'facebook.url' => 'رابط فيسبوك غير صالح.',
            'facebook.starts_with' => 'يجب أن يبدأ رابط فيسبوك بـ https://www.facebook.com',
            'x.url' => 'رابط X غير صالح.',
            'x.starts_with' => 'يجب أن يبدأ رابط X بـ https://x.com',
            'instagram.url' => 'رابط انستغرام غير صالح.',
            'instagram.starts_with' => 'يجب أن يبدأ رابط انستغرام بـ https://www.instagram.com',
            'telegram.url' => 'رابط تيليجرام غير صالح.',
            'telegram.starts_with' => 'يجب أن يبدأ رابط تيليجرام بـ https://t.me',
            'tiktok.url' => 'رابط تيك توك غير صالح.',
            'tiktok.starts_with' => 'يجب أن يبدأ رابط تيك توك بـ https://www.tiktok.com',
            'whatsapp.min' => 'رقم واتساب يجب أن يكون 11 رقمًا.',
            'whatsapp.max' => 'رقم واتساب يجب أن يكون 11 رقمًا.',
            'whatsapp.starts_with' => 'رقم واتساب يجب أن يبدأ بـ 07',
            'youtube.url' => 'رابط يوتيوب غير صالح.',
            'youtube.starts_with' => 'يجب أن يبدأ رابط يوتيوب بـ https://www.youtube.com',
            'email.email' => 'البريد الإلكتروني غير صالح.',
        ];
    }
}
