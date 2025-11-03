<?php
// app/Services/MediaService.php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Exception;

class MediaService
{
    protected ImageManager $imageManager;
    protected array $allowedVideoFormats = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'mkv'];
    protected int $maxVideoSize = 100 * 1024 * 1024; // 100MB
    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function uploadImage(UploadedFile $image, string $path = 'articles/images'): array
    {
        try {
            $filename = uniqid() . '_' . time() . '.webp';
            $thumbnailName = 'thumb_' . $filename;

            // إنشاء المجلد إذا لم يكن موجوداً
            Storage::disk('public')->makeDirectory($path);

            // تحسين الصورة وتحويلها لـ WebP
            $optimizedImage = $this->imageManager->read($image->getPathname());
            $optimizedImage->scaleDown(1200, null);
            $optimizedImageContent = (string) $optimizedImage->toWebp(80);

            // إنشاء thumbnail
            $thumbnail = $this->imageManager->read($image->getPathname());
            $thumbnail->cover(300, 200);
            $thumbnailContent = (string) $thumbnail->toWebp(70);

            // حفظ الملفات
            Storage::disk('public')->put("{$path}/{$filename}", $optimizedImageContent);
            Storage::disk('public')->put("{$path}/{$thumbnailName}", $thumbnailContent);

            return [
                'path' => "{$path}/{$filename}",
                'thumbnail' => "{$path}/{$thumbnailName}",
                'metadata' => [
                    'size' => Storage::disk('public')->size("{$path}/{$filename}"),
                    'dimensions' => $optimizedImage->width() . 'x' . $optimizedImage->height(),
                    'format' => 'webp'
                ]
            ];
        } catch (Exception $e) {
            throw new Exception("Failed to upload image: " . $e->getMessage());
        }
    }

    public function uploadVideo(UploadedFile $video, string $path = 'news/videos'): array
    {
        $videoPath = null;

        try {
            // التحقق الأساسي من الملف
            if (!$video->isValid()) {
                 return redirect()->back()->with('error','error1');
            }

            // // التحقق من نوع الملف
            // if (!$this->isValidVideo($video)) {
            //     throw new Exception("File type not allowed or file too large");
            // }

            // إنشاء المجلد إذا لم يكن موجوداً
            Storage::disk('public')->makeDirectory($path);

            // الحصول على الامتداد بشكل آمن
            $extension = $this->getSafeFileExtension($video);
            $filename = uniqid() . '_' . time() . '.' . $extension;

            // طريقة آمنة لحفظ الفيديو
            $videoPath = $this->safeVideoStore($video, $path, $filename);

            // التحقق من أن المسار غير فارغ
            if (empty($videoPath)) {
                throw new Exception("Video storage failed - empty path returned");
            }

            // التحقق من وجود الملف فعلياً
            if (!Storage::disk('public')->exists($videoPath)) {
                throw new Exception("Stored video file not found at path: " . $videoPath);
            }

            // إنشاء thumbnail للفيديو
            $thumbnailPath = $this->generateVideoThumbnail($videoPath, $path);

            // الحصول على مدة الفيديو والمعلومات
            $videoInfo = $this->getVideoInfo($videoPath);

            return [
                'path' => $videoPath,
                'thumbnail' => $thumbnailPath,
                'metadata' => [
                    'size' => Storage::disk('public')->size($videoPath),
                    'duration' => $videoInfo['duration'],
                    'format' => $extension,
                    'dimensions' => $videoInfo['dimensions'] ?? null
                ]
            ];

        } catch (Exception $e) {
            // تنظيف الملفات إذا فشلت العملية
            if (!empty($videoPath) && Storage::disk('public')->exists($videoPath)) {
                Storage::disk('public')->delete($videoPath);
            }
            throw new Exception("Failed to upload video: " . $e->getMessage());
        }
    }

     protected function getSafeFileExtension(UploadedFile $file): string
    {
        // المحاولة الأولى: استخدام getClientOriginalExtension
        $extension = $file->getClientOriginalExtension();
        if (!empty($extension) && $extension !== 'tmp') {
            return strtolower($extension);
        }

        // المحاولة الثانية: استخدام guessExtension
        $extension = $file->guessExtension();
        if (!empty($extension) && $extension !== 'tmp') {
            return strtolower($extension);
        }

        // المحاولة الثالثة: استخدام MIME type
        $mime = $file->getMimeType();
        $mimeToExtension = [
            'video/mp4' => 'mp4',
            'video/avi' => 'avi',
            'video/quicktime' => 'mov',
            'video/x-ms-wmv' => 'wmv',
            'video/x-flv' => 'flv',
            'video/webm' => 'webm',
            'video/x-matroska' => 'mkv',
            'video/mpeg' => 'mpeg',
        ];

        if (isset($mimeToExtension[$mime])) {
            return $mimeToExtension[$mime];
        }

        // الإفتراضي: mp4
        return 'mp4';
    }

    protected function safeVideoStore(UploadedFile $video, string $path, string $filename): string
    {
        // المحاولة 1: استخدام move مباشرة
        try {
            $fullPath = "{$path}/{$filename}";
            $video->move(Storage::disk('public')->path($path), $filename);

            if (Storage::disk('public')->exists($fullPath)) {
                return $fullPath;
            }
        } catch (Exception $e) {
            \Log::warning('Method 1 (move) failed: ' . $e->getMessage());
        }

        // المحاولة 2: استخدام put مع محتوى الملف
        try {
            $fullPath = "{$path}/{$filename}";
            $fileContent = file_get_contents($video->getRealPath());

            if (Storage::disk('public')->put($fullPath, $fileContent)) {
                return $fullPath;
            }
        } catch (Exception $e) {
            \Log::warning('Method 2 (put) failed: ' . $e->getMessage());
        }

        // المحاولة 3: استخدام storeAs مع disk مختلف
        try {
            $storedPath = $video->storeAs($path, $filename, 'public');
            if (!empty($storedPath)) {
                return $storedPath;
            }
        } catch (Exception $e) {
            \Log::warning('Method 3 (storeAs) failed: ' . $e->getMessage());
        }

        throw new Exception("All video storage methods failed");
    }

    protected function generateVideoThumbnail(string $videoPath, string $path): ?string
    {
        try {
            $thumbnailName = 'thumb_' . pathinfo($videoPath, PATHINFO_FILENAME) . '.jpg';
            $thumbnailPath = "{$path}/{$thumbnailName}";

            // التحقق من وجود الفيديو أولاً
            if (!Storage::disk('public')->exists($videoPath)) {
                throw new Exception("Video file not found for thumbnail generation");
            }

            FFMpeg::fromDisk('public')
                ->open($videoPath)
                ->getFrameFromSeconds(1)
                ->export()
                ->toDisk('public')
                ->save($thumbnailPath);

            return $thumbnailPath;
        } catch (Exception $e) {
            \Log::warning('Failed to generate video thumbnail: ' . $e->getMessage());
            return null;
        }
    }

    protected function getVideoInfo(string $videoPath): array
    {
        try {
            $duration = FFMpeg::fromDisk('public')
                ->open($videoPath)
                ->getDurationInSeconds();

            return [
                'duration' => $duration,
                'dimensions' => null // يمكن إضافة استخراج الأبعاد لاحقاً
            ];
        } catch (Exception $e) {
            \Log::warning('Could not get video info: ' . $e->getMessage());
            return [
                'duration' => 0,
                'dimensions' => null
            ];
        }
    }

    public function deleteMedia(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
