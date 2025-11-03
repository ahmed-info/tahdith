<?php
// app/Jobs/ProcessNewsMedia.php
namespace App\Jobs;

use App\Models\Article;
use App\Services\NewsMediaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class ProcessNewsMedia implements ShouldQueue
{
    use Queueable;

    private $article;
    private $filePath;

    public function __construct(Article $article, string $filePath)
    {
        $this->article = $article;
        $this->filePath = $filePath;
    }

    public function handle(NewsMediaService $mediaService)
    {
        // معالجة الفيديو أو الصورة في الخلفية
    }
}
